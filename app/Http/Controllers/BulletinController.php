<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\User;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinController extends Controller
{
    public function index()
    {
        $eleves = User::where('role', 'eleve')
            ->orderBy('niveau')
            ->orderBy('classe')
            ->orderBy('name')
            ->get();

        return view('admin.bulletins.index', compact('eleves'));
    }

    public function generer(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'trimestre' => 'required|in:1er,2e,3e',
            'annee_scolaire' => 'required|string',
        ]);

        $bulletin = Bulletin::genererBulletin(
            $request->user_id,
            $request->trimestre,
            $request->annee_scolaire
        );

        if (!$bulletin) {
            return back()->with('error', 'Impossible de générer le bulletin pour cet utilisateur.');
        }

        return redirect()->route('admin.bulletins.show', $bulletin)
            ->with('success', 'Bulletin généré avec succès.');
    }

    public function show(Bulletin $bulletin)
    {
        $bulletin->load(['user', 'bulletinMatieres.matiere.enseignant']);
        
        return view('admin.bulletins.show', compact('bulletin'));
    }

    public function edit(Bulletin $bulletin)
    {
        $bulletin->load(['user', 'bulletinMatieres.matiere']);
        
        return view('admin.bulletins.edit', compact('bulletin'));
    }

    public function update(Request $request, Bulletin $bulletin)
    {
        $request->validate([
            'appreciation_generale' => 'nullable|string|max:1000',
            'is_published' => 'boolean',
            'appreciations' => 'array',
            'appreciations.*' => 'nullable|string|max:500',
        ]);

        // Vérifier si le bulletin peut être modifié
        if (!$bulletin->peutEtreModifie()) {
            return back()->with('error', 'Ce bulletin ne peut plus être modifié car il est ' . $bulletin->statut_libelle . '.');
        }

        $bulletin->update([
            'appreciation_generale' => $request->appreciation_generale,
            'is_published' => $request->boolean('is_published'),
        ]);

        // Mettre à jour les appréciations des matières
        if ($request->has('appreciations')) {
            foreach ($request->appreciations as $bulletinMatiereId => $appreciation) {
                $bulletin->bulletinMatieres()
                    ->where('id', $bulletinMatiereId)
                    ->update(['appreciation' => $appreciation]);
            }
        }

        return redirect()->route('admin.bulletins.show', $bulletin)
            ->with('success', 'Bulletin mis à jour avec succès.');
    }

    /**
     * Soumettre le bulletin pour validation
     */
    public function soumettrePourValidation(Bulletin $bulletin)
    {
        if ($bulletin->soumettrePourValidation()) {
            return back()->with('success', 'Bulletin soumis pour validation avec succès.');
        }
        
        return back()->with('error', 'Impossible de soumettre ce bulletin pour validation.');
    }

    /**
     * Valider un bulletin (Admin seulement)
     */
    public function valider(Request $request, Bulletin $bulletin)
    {
        $request->validate([
            'commentaire_validation' => 'nullable|string|max:1000'
        ]);

        if ($bulletin->valider(auth()->id(), $request->commentaire_validation)) {
            return back()->with('success', 'Bulletin validé avec succès.');
        }
        
        return back()->with('error', 'Impossible de valider ce bulletin.');
    }

    /**
     * Verrouiller un bulletin après génération PDF
     */
    public function verrouiller(Bulletin $bulletin)
    {
        if ($bulletin->verrouiller()) {
            return back()->with('success', 'Bulletin verrouillé avec succès.');
        }
        
        return back()->with('error', 'Impossible de verrouiller ce bulletin.');
    }

    /**
     * Interface de validation pour les admins
     */
    public function indexValidation()
    {
        $bulletinsEnAttente = Bulletin::where('statut', 'en_attente')
            ->with(['user', 'validateur'])
            ->orderBy('created_at', 'desc')
            ->get();

        $bulletinsValides = Bulletin::where('statut', 'valide')
            ->with(['user', 'validateur'])
            ->orderBy('date_validation', 'desc')
            ->limit(20)
            ->get();

        return view('admin.bulletins.validation', compact('bulletinsEnAttente', 'bulletinsValides'));
    }

    public function downloadPdf(Bulletin $bulletin)
    {
        $bulletin->load(['user', 'bulletinMatieres.matiere.enseignant']);
        
        $pdf = Pdf::loadView('admin.bulletins.pdf', compact('bulletin'));
        
        $filename = "bulletin_{$bulletin->user->name}_{$bulletin->trimestre}_{$bulletin->annee_scolaire}.pdf";
        $filename = str_replace(' ', '_', $filename);
        
        return $pdf->download($filename);
    }

    public function eleveIndex()
    {
        $user = auth()->user();
        
        if ($user->role !== 'eleve') {
            return redirect()->route('dashboard');
        }

        $bulletins = Bulletin::where('user_id', $user->id)
            ->where('is_published', true)
            ->orderByDesc('annee_scolaire')
            ->orderByDesc('trimestre')
            ->get();

        return view('student.bulletins.index', compact('bulletins'));
    }

    public function eleveShow(Bulletin $bulletin)
    {
        $user = auth()->user();
        
        if ($user->role !== 'eleve' || $bulletin->user_id !== $user->id || !in_array($bulletin->statut, ['valide', 'verrouille'])) {
            abort(403);
        }

        $bulletin->load(['bulletinMatieres.matiere.enseignant']);
        
        return view('student.bulletins.show', compact('bulletin'));
    }

    public function eleveDownloadPdf(Bulletin $bulletin)
    {
        $user = auth()->user();
        
        if ($user->role !== 'eleve' || $bulletin->user_id !== $user->id || !in_array($bulletin->statut, ['valide', 'verrouille'])) {
            abort(403);
        }

        return $this->downloadPdf($bulletin);
    }
}
