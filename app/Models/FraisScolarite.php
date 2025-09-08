<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FraisScolarite extends Model
{
    
    protected $fillable = [
        'libelle',
        'montant',
        'annee_scolaire',
        'trimestre',
        'description',
        'actif',
        'date_echeance',
        'jours_grace',
        'envoyer_rappel'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'actif' => 'boolean',
        'date_echeance' => 'date',
        'envoyer_rappel' => 'boolean'
    ];

    /**
     * Relation avec les paiements
     */
    public function paiements()
    {
        return $this->hasMany(Paiement::class, 'frais_scolarite_id');
    }

    /**
     * Calculer le montant total payé pour ce type de frais
     */
    public function getMontantPayeAttribute()
    {
        return $this->paiements()->sum('montant');
    }

    /**
     * Calculer le montant restant
     */
    public function getMontantRestantAttribute()
    {
        return $this->montant - $this->montant_paye;
    }

    /**
     * Scope pour les frais actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour une année scolaire donnée
     */
    public function scopeAnneeScolaire($query, $annee)
    {
        return $query->where('annee_scolaire', $annee);
    }
}