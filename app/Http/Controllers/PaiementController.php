<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\User;
use App\Models\FraisScolarite;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        // Liste tous les paiements avec élève et type de frais
        $paiements = Paiement::with(['user', 'frais'])->get();
        return view('admin.paiements.index', compact('paiements'));
    }

    public function create()
    {
        // Liste des élèves et frais disponibles
        $users = User::where('role', 'eleve')->get();
        $frais = FraisScolarite::all();

        return view('admin.paiements.create', compact('users', 'frais'));
    }

    /**
     * Afficher un paiement spécifique
     */
    public function show(Paiement $paiement)
    {
        $paiement->load(['user', 'frais']);
        return view('admin.paiements.show', compact('paiement'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'frais_scolarite_id'  => 'required|exists:frais_scolarites,id',
            'montant'   => 'required|numeric|min:0',
            'date'      => 'required|date',
            'reference' => 'nullable|string',
            'moyen_paiement' => 'nullable|string',
            'statut'    => 'nullable|string|in:payé,en_attente,annulé',
        ]);

        Paiement::create([
            'user_id'   => $request->user_id,
            'frais_scolarite_id'  => $request->frais_scolarite_id,
            'montant'   => $request->montant,
            'date'      => $request->date,
            'reference' => $request->reference,
            'moyen_paiement' => $request->moyen_paiement,
            'statut'    => $request->statut ?? 'payé',
        ]);

        return redirect()->route('admin.paiements.index')->with('success', 'Paiement enregistré avec succès.');
    }

    public function edit(Paiement $paiement)
    {
        $users = User::where('role', 'eleve')->get();
        $frais = FraisScolarite::all();

        return view('admin.paiements.edit', compact('paiement', 'users', 'frais'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'statut'  => 'required|string|in:payé,en_attente,annulé',
        ]);

        $paiement->update($request->only(['montant', 'statut']));

        return redirect()->route('admin.paiements.index')->with('success', 'Paiement mis à jour.');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('admin.paiements.index')->with('success', 'Paiement supprimé.');
    }

    /**
     * Suivi des paiements par classe
     */
    public function suiviClasse()
    {
        // $suivi = ... // logique de suivi par classe
        return view('paiements.suivi-classe'); // à créer
    }

    /**
     * Suivi des paiements par élève
     */
    public function suiviEleve()
    {
        // $suivi = ... // logique de suivi par élève
        return view('paiements.suivi-eleve'); // à créer
    }

    /**
     * Statistiques globales des paiements
     */
    public function statistiques()
    {
        // $stats = ... // logique statistiques
        return view('paiements.statistiques'); // à créer
    }
}
