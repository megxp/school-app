<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Fichier;
use App\Models\User;
use Illuminate\Http\Request;

class MatieresController extends Controller
{
    public function index()
    {
        $matieres = Matiere::with(['fichiers' => fn($q) => $q->latest(), 'enseignant'])
            ->orderBy('niveau')
            ->orderBy('nom')
            ->get();

        // Grouper par niveau pour l'affichage
        $matieresByNiveau = $matieres->groupBy('niveau');

        return view('admin.matieres.index', compact('matieresByNiveau'));
    }

    public function create()
    {
        $niveaux = ['6e', '5e', '4e', '3e', '2nde', '1ere', 'Tle'];
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();
        
        return view('admin.matieres.create', compact('niveaux', 'enseignants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:matieres',
            'niveau' => 'required|string',
            'enseignant_id' => 'nullable|exists:users,id',
            'coefficient_matiere' => 'required|numeric|min:0.1|max:10',
            'description' => 'nullable|string|max:1000',
        ]);

        Matiere::create($request->all());

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière créée avec succès.');
    }

    public function show(Matiere $matiere)
    {
        $matiere->load(['enseignant', 'notes.user']);
        
        return view('admin.matieres.show', compact('matiere'));
    }

    public function edit(Matiere $matiere)
    {
        $niveaux = ['6e', '5e', '4e', '3e', '2nde', '1ere', 'Tle'];
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();
        
        return view('admin.matieres.edit', compact('matiere', 'niveaux', 'enseignants'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:matieres,code,' . $matiere->id,
            'niveau' => 'required|string',
            'enseignant_id' => 'nullable|exists:users,id',
            'coefficient_matiere' => 'required|numeric|min:0.1|max:10',
            'description' => 'nullable|string|max:1000',
        ]);

        $matiere->update($request->all());

        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière mise à jour avec succès.');
    }

    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        
        return redirect()->route('admin.matieres.index')
            ->with('success', 'Matière supprimée avec succès.');
    }

    public function storeFichier(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'document' => ['required','file','max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png'],
        ]);

        $file = $data['document'];
        $path = $file->store('matieres', 'public');

        Fichier::create([
            'user_id'      => auth()->id(),
            'matiere_id'   => $matiere->id,
            'nom_original' => $file->getClientOriginalName(),
            'chemin'       => $path,
            'taille'       => $file->getSize(),
        ]);

        return back()->with('success', 'Fichier ajouté avec succès.');
    }
}
