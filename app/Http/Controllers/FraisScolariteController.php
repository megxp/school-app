<?php

namespace App\Http\Controllers;

use App\Models\FraisScolarite;
use Illuminate\Http\Request;

class FraisScolariteController extends Controller
{
    /**
     * Afficher la liste des frais scolaires
     */
    public function index()
    {
        $frais = FraisScolarite::withCount('paiements')
            ->orderBy('annee_scolaire', 'desc')
            ->orderBy('trimestre')
            ->get();
            
        return view('admin.frais.index', compact('frais'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('admin.frais.create');
    }

    /**
     * Enregistrer un nouveau frais
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'annee_scolaire' => 'required|string|max:255',
            'trimestre' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'actif' => 'boolean'
        ]);

        FraisScolarite::create([
            'libelle' => $request->libelle,
            'montant' => $request->montant,
            'annee_scolaire' => $request->annee_scolaire,
            'trimestre' => $request->trimestre,
            'description' => $request->description,
            'actif' => $request->has('actif')
        ]);

        return redirect()->route('admin.frais.index')
            ->with('success', 'Frais scolaire créé avec succès.');
    }

    /**
     * Afficher un frais spécifique
     */
    public function show(FraisScolarite $frais)
    {
        $frais->load(['paiements.user']);
        return view('admin.frais.show', compact('frais'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(FraisScolarite $frais)
    {
        return view('admin.frais.edit', compact('frais'));
    }

    /**
     * Mettre à jour un frais
     */
    public function update(Request $request, FraisScolarite $frais)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'annee_scolaire' => 'required|string|max:255',
            'trimestre' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'actif' => 'boolean'
        ]);

        $frais->update([
            'libelle' => $request->libelle,
            'montant' => $request->montant,
            'annee_scolaire' => $request->annee_scolaire,
            'trimestre' => $request->trimestre,
            'description' => $request->description,
            'actif' => $request->has('actif')
        ]);

        return redirect()->route('admin.frais.index')
            ->with('success', 'Frais scolaire mis à jour avec succès.');
    }

    /**
     * Supprimer un frais
     */
    public function destroy(FraisScolarite $frais)
    {
        // Vérifier s'il y a des paiements associés
        if ($frais->paiements()->count() > 0) {
            return redirect()->route('admin.frais.index')
                ->with('error', 'Impossible de supprimer ce frais car il y a des paiements associés.');
        }

        $frais->delete();
        
        return redirect()->route('admin.frais.index')
            ->with('success', 'Frais scolaire supprimé avec succès.');
    }

    /**
     * Activer/Désactiver un frais
     */
    public function toggle(FraisScolarite $frais)
    {
        $frais->update(['actif' => !$frais->actif]);
        
        $status = $frais->actif ? 'activé' : 'désactivé';
        return redirect()->route('admin.frais.index')
            ->with('success', "Frais scolaire {$status} avec succès.");
    }
}
