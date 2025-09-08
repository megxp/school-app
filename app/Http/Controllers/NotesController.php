<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Http\Request;

class NotesController extends Controller
{
    // Vue pour les élèves
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'eleve') {
            $notes = Note::with(['matiere', 'matiere.enseignant'])
                ->where('user_id', $user->id)
                ->orderByDesc('date_evaluation')
                ->get();

            // Calculer les moyennes par matière
            $matieres = Matiere::where('niveau', $user->niveau)->get();
            $moyennesParMatiere = collect();
            
            foreach ($matieres as $matiere) {
                $moyenne = $matiere->getMoyenneForUser($user->id);
                if ($moyenne !== null) {
                    $moyennesParMatiere->put($matiere->nom, $moyenne);
                }
            }

            return view('student.notes.index', compact('notes', 'matieres', 'moyennesParMatiere'));
        }

        return redirect()->route('dashboard');
    }

    // Gestion des notes pour les admins
    public function adminIndex()
    {
        $matieres = Matiere::with('enseignant')->orderBy('niveau')->orderBy('nom')->get();
        $eleves = User::where('role', 'eleve')->orderBy('niveau')->orderBy('classe')->orderBy('name')->get();
        
        return view('admin.notes.index', compact('matieres', 'eleves'));
    }

    public function create()
    {
        $matieres = Matiere::with('enseignant')->orderBy('niveau')->orderBy('nom')->get();
        $eleves = User::where('role', 'eleve')->orderBy('niveau')->orderBy('classe')->orderBy('name')->get();
        $typesEvaluation = ['devoir', 'controle', 'examen', 'oral', 'tp'];
        
        return view('admin.notes.create', compact('matieres', 'eleves', 'typesEvaluation'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'matiere_id' => 'required|exists:matieres,id',
            'valeur' => 'required|numeric|min:0',
            'note_sur' => 'required|numeric|min:0.1|max:100',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'type_evaluation' => 'required|string',
            'date_evaluation' => 'required|date',
            'observation' => 'nullable|string|max:500',
        ]);

        // Vérifier que la note ne dépasse pas le maximum
        if ($request->valeur > $request->note_sur) {
            return back()->withErrors(['valeur' => 'La note ne peut pas dépasser la note maximale.'])->withInput();
        }

        Note::create($request->all());

        return redirect()->route('admin.notes.index')
            ->with('success', 'Note ajoutée avec succès.');
    }

    public function show(Note $note)
    {
        $note->load(['user', 'matiere.enseignant']);
        return view('admin.notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        $matieres = Matiere::with('enseignant')->orderBy('niveau')->orderBy('nom')->get();
        $eleves = User::where('role', 'eleve')->orderBy('niveau')->orderBy('classe')->orderBy('name')->get();
        $typesEvaluation = ['devoir', 'controle', 'examen', 'oral', 'tp'];
        
        return view('admin.notes.edit', compact('note', 'matieres', 'eleves', 'typesEvaluation'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'matiere_id' => 'required|exists:matieres,id',
            'valeur' => 'required|numeric|min:0',
            'note_sur' => 'required|numeric|min:0.1|max:100',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'type_evaluation' => 'required|string',
            'date_evaluation' => 'required|date',
            'observation' => 'nullable|string|max:500',
        ]);

        if ($request->valeur > $request->note_sur) {
            return back()->withErrors(['valeur' => 'La note ne peut pas dépasser la note maximale.'])->withInput();
        }

        $note->update($request->all());

        return redirect()->route('admin.notes.index')
            ->with('success', 'Note mise à jour avec succès.');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        
        return redirect()->route('admin.notes.index')
            ->with('success', 'Note supprimée avec succès.');
    }

    // Saisie rapide de notes par matière et classe
    public function saisieRapide(Request $request)
    {
        $matiere = null;
        $eleves = collect();
        
        if ($request->has('matiere_id') && $request->matiere_id) {
            $matiere = Matiere::findOrFail($request->matiere_id);
            $eleves = User::where('role', 'eleve')
                ->where('niveau', $matiere->niveau)
                ->orderBy('classe')
                ->orderBy('name')
                ->get();
        }
        
        $matieres = Matiere::with('enseignant')->orderBy('niveau')->orderBy('nom')->get();
        $typesEvaluation = ['devoir', 'controle', 'examen', 'oral', 'tp'];
        
        return view('admin.notes.saisie-rapide', compact('matieres', 'matiere', 'eleves', 'typesEvaluation'));
    }

    public function storeSaisieRapide(Request $request)
    {
        $request->validate([
            'matiere_id' => 'required|exists:matieres,id',
            'type_evaluation' => 'required|string',
            'date_evaluation' => 'required|date',
            'note_sur' => 'required|numeric|min:0.1|max:100',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'notes' => 'required|array',
            'notes.*.user_id' => 'required|exists:users,id',
            'notes.*.valeur' => 'required|numeric|min:0',
            'notes.*.observation' => 'nullable|string|max:500',
        ]);

        $notesCreated = 0;
        
        foreach ($request->notes as $noteData) {
            if ($noteData['valeur'] <= $request->note_sur) {
                Note::create([
                    'user_id' => $noteData['user_id'],
                    'matiere_id' => $request->matiere_id,
                    'valeur' => $noteData['valeur'],
                    'note_sur' => $request->note_sur,
                    'coefficient' => $request->coefficient,
                    'type_evaluation' => $request->type_evaluation,
                    'date_evaluation' => $request->date_evaluation,
                    'observation' => $noteData['observation'] ?? null,
                ]);
                $notesCreated++;
            }
        }

        return redirect()->route('admin.notes.index')
            ->with('success', "{$notesCreated} notes ajoutées avec succès.");
    }
}
