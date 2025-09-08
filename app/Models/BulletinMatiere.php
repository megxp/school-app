<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulletinMatiere extends Model
{
    protected $fillable = [
        'bulletin_id',
        'matiere_id',
        'moyenne_matiere',
        'appreciation'
    ];

    protected $casts = [
        'moyenne_matiere' => 'decimal:2',
    ];

    /**
     * Relations
     */
    public function bulletin()
    {
        return $this->belongsTo(Bulletin::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    /**
     * Obtenir l'appréciation selon la moyenne
     */
    public function getAppreciationAutomatiqueAttribute()
    {
        if ($this->moyenne_matiere === null) {
            return 'Non évalué';
        }

        if ($this->moyenne_matiere >= 16) {
            return 'Très bien';
        } elseif ($this->moyenne_matiere >= 14) {
            return 'Bien';
        } elseif ($this->moyenne_matiere >= 12) {
            return 'Assez bien';
        } elseif ($this->moyenne_matiere >= 10) {
            return 'Passable';
        } else {
            return 'Insuffisant';
        }
    }
}
