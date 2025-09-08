<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Recu extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_recu',
        'paiement_id',
        'user_id',
        'montant',
        'date_paiement',
        'moyen_paiement',
        'details',
        'statut',
        'nb_telechargements',
        'derniere_consultation'
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'date',
        'derniere_consultation' => 'datetime',
    ];

    /**
     * Relation avec le paiement
     */
    public function paiement()
    {
        return $this->belongsTo(Paiement::class);
    }

    /**
     * Relation avec l'élève
     */
    public function eleve()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation avec l'utilisateur (alias)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Générer un numéro de reçu unique
     */
    public static function genererNumeroRecu()
    {
        $annee = date('Y');
        $mois = date('m');
        
        // Format: REC-YYYY-MM-XXXX
        $prefix = "REC-{$annee}-{$mois}-";
        
        // Trouver le dernier numéro pour ce mois
        $dernierRecu = self::where('numero_recu', 'like', $prefix . '%')
            ->orderBy('numero_recu', 'desc')
            ->first();
        
        if ($dernierRecu) {
            $dernierNumero = intval(substr($dernierRecu->numero_recu, -4));
            $nouveauNumero = $dernierNumero + 1;
        } else {
            $nouveauNumero = 1;
        }
        
        return $prefix . str_pad($nouveauNumero, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Incrémenter le compteur de téléchargements
     */
    public function incrementerTelechargements()
    {
        $this->increment('nb_telechargements');
        $this->update(['derniere_consultation' => now()]);
    }

    /**
     * Scope pour les reçus valides
     */
    public function scopeValides($query)
    {
        return $query->where('statut', 'valide');
    }

    /**
     * Scope pour une période donnée
     */
    public function scopePeriode($query, $debut, $fin)
    {
        return $query->whereBetween('date_paiement', [$debut, $fin]);
    }

    /**
     * Scope pour un élève donné
     */
    public function scopeEleve($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Formater le montant pour l'affichage
     */
    public function getMontantFormateAttribute()
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Obtenir le nom de l'élève
     */
    public function getNomEleveAttribute()
    {
        return $this->eleve ? $this->eleve->name : 'Élève inconnu';
    }

    /**
     * Vérifier si le reçu est récent (moins de 30 jours)
     */
    public function getEstRecentAttribute()
    {
        return $this->created_at->diffInDays(now()) <= 30;
    }
}
