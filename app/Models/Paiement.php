<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Paiement extends Model
{
    protected $fillable = [
        'user_id', 
        'frais_scolarite_id', 
        'montant', 
        'date',
        'reference',
        'numero_recu',
        'recu_genere',
        'date_recu',
        'observations',
        'moyen_paiement',
        'statut'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date' => 'date',
        'date_recu' => 'datetime',
        'recu_genere' => 'boolean'
    ];

    /**
     * Relation avec l'élève (User)
     */
    public function eleve()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec l'utilisateur (alias pour eleve)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec le type de frais
     */
    public function frais()
    {
        return $this->belongsTo(FraisScolarite::class, 'frais_scolarite_id');
    }

    /**
     * Relation avec le reçu
     */
    public function recu()
    {
        return $this->hasOne(Recu::class);
    }

    /**
     * Scope pour les paiements payés
     */
    public function scopePayes($query)
    {
        return $query->where('statut', 'payé');
    }

    /**
     * Scope pour les paiements en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date', [$debut, $fin]);
    }

    /**
     * Générer un reçu pour ce paiement
     */
    public function genererRecu()
    {
        if ($this->recu_genere || $this->statut !== 'payé') {
            return false;
        }

        $numeroRecu = Recu::genererNumeroRecu();
        
        // Créer le reçu
        $recu = Recu::create([
            'numero_recu' => $numeroRecu,
            'paiement_id' => $this->id,
            'user_id' => $this->user_id,
            'montant' => $this->montant,
            'date_paiement' => $this->date,
            'moyen_paiement' => $this->moyen_paiement,
            'details' => $this->frais->libelle ?? 'Paiement frais scolaires',
            'statut' => 'valide'
        ]);

        // Mettre à jour le paiement
        $this->update([
            'numero_recu' => $numeroRecu,
            'recu_genere' => true,
            'date_recu' => now()
        ]);

        return $recu;
    }

    /**
     * Vérifier si le paiement est en retard
     */
    public function getEstEnRetardAttribute()
    {
        if (!$this->frais || !$this->frais->date_echeance) {
            return false;
        }

        $dateEcheance = Carbon::parse($this->frais->date_echeance);
        $joursGrace = $this->frais->jours_grace ?? 0;
        $dateLimite = $dateEcheance->addDays($joursGrace);

        return $this->statut !== 'payé' && now()->gt($dateLimite);
    }

    /**
     * Calculer les jours de retard
     */
    public function getJoursRetardAttribute()
    {
        if (!$this->est_en_retard) {
            return 0;
        }

        $dateEcheance = Carbon::parse($this->frais->date_echeance);
        $joursGrace = $this->frais->jours_grace ?? 0;
        $dateLimite = $dateEcheance->addDays($joursGrace);

        return now()->diffInDays($dateLimite);
    }

    /**
     * Formater le montant
     */
    public function getMontantFormateAttribute()
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Obtenir le statut avec badge
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'payé' => 'success',
            'en_attente' => 'warning',
            'annulé' => 'danger',
            'en_retard' => 'danger'
        ];

        $statut = $this->est_en_retard ? 'en_retard' : $this->statut;
        $classe = $badges[$statut] ?? 'secondary';

        return [
            'statut' => $statut,
            'classe' => $classe,
            'libelle' => ucfirst(str_replace('_', ' ', $statut))
        ];
    }
}
