<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = [
        'nom', 
        'code', 
        'niveau', 
        'enseignant_id', 
        'coefficient_matiere', 
        'description'
    ];

    protected $casts = [
        'coefficient_matiere' => 'decimal:1',
    ];

    /**
     * Relations
     */
    public function notes() 
    { 
        return $this->hasMany(Note::class); 
    }
    
    public function fichiers() 
    { 
        return $this->hasMany(Fichier::class); 
    }

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function bulletinMatieres()
    {
        return $this->hasMany(BulletinMatiere::class);
    }

    /**
     * Scopes
     */
    public function scopeByNiveau($query, $niveau)
    {
        return $query->where('niveau', $niveau);
    }

    /**
     * Calculer la moyenne d'un élève pour cette matière
     */
    public function getMoyenneForUser($userId, $trimestre = null, $anneeScolaire = null)
    {
        $notesQuery = $this->notes()->where('user_id', $userId);
        
        if ($trimestre && $anneeScolaire) {
            // Filtrer par trimestre si spécifié
            $startDate = $this->getTrimestreStartDate($trimestre, $anneeScolaire);
            $endDate = $this->getTrimestreEndDate($trimestre, $anneeScolaire);
            $notesQuery->whereBetween('date_evaluation', [$startDate, $endDate]);
        }
        
        $notes = $notesQuery->get();
        
        if ($notes->isEmpty()) {
            return null;
        }

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            // Convertir la note sur 20
            $noteOn20 = ($note->valeur / $note->note_sur) * 20;
            $totalPoints += $noteOn20 * $note->coefficient;
            $totalCoefficients += $note->coefficient;
        }

        return $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : null;
    }

    /**
     * Obtenir toutes les matières d'un niveau
     */
    public static function getMatieresForNiveau($niveau)
    {
        return self::where('niveau', $niveau)->with('enseignant')->get();
    }

    private function getTrimestreStartDate($trimestre, $anneeScolaire)
    {
        $year = explode('-', $anneeScolaire)[0];
        
        switch ($trimestre) {
            case '1er':
                return "{$year}-09-01";
            case '2e':
                return "{$year}-01-01";
            case '3e':
                return "{$year}-04-01";
            default:
                return "{$year}-09-01";
        }
    }

    private function getTrimestreEndDate($trimestre, $anneeScolaire)
    {
        $year = explode('-', $anneeScolaire)[0];
        $nextYear = $year + 1;
        
        switch ($trimestre) {
            case '1er':
                return "{$year}-12-31";
            case '2e':
                return "{$nextYear}-03-31";
            case '3e':
                return "{$nextYear}-06-30";
            default:
                return "{$nextYear}-06-30";
        }
    }
}
