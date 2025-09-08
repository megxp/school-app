<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'user_id',
        'matiere_id',
        'valeur',
        'coefficient',
        'type_evaluation',
        'date_evaluation',
        'note_sur',
        'observation',
        'commentaire',
        'trimestre',
        'annee_scolaire'
    ];

    protected $casts = [
        'valeur' => 'decimal:2',
        'coefficient' => 'decimal:1',
        'note_sur' => 'decimal:2',
        'date_evaluation' => 'date',
    ];

    /**
     * Relations
     */
    public function matiere() 
    { 
        return $this->belongsTo(Matiere::class); 
    }
    
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }

    /**
     * Scopes
     */
    public function scopeByTrimestre($query, $trimestre, $anneeScolaire)
    {
        $startDate = $this->getTrimestreStartDate($trimestre, $anneeScolaire);
        $endDate = $this->getTrimestreEndDate($trimestre, $anneeScolaire);
        
        return $query->whereBetween('date_evaluation', [$startDate, $endDate]);
    }

    public function scopeByMatiere($query, $matiereId)
    {
        return $query->where('matiere_id', $matiereId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Accessors
     */
    public function getNoteOn20Attribute()
    {
        if ($this->note_sur == 0) return 0;
        return round(($this->valeur / $this->note_sur) * 20, 2);
    }

    public function getTypeEvaluationLabelAttribute()
    {
        $types = [
            'devoir' => 'Devoir',
            'controle' => 'Contrôle',
            'examen' => 'Examen',
            'oral' => 'Oral',
            'tp' => 'Travaux Pratiques'
        ];

        return $types[$this->type_evaluation] ?? ucfirst($this->type_evaluation);
    }

    /**
     * Calculer la note pondérée
     */
    public function getNotePondereeAttribute()
    {
        return $this->note_on_20 * $this->coefficient;
    }

    /**
     * Calculer la moyenne pondérée d'un élève pour une matière
     */
    public static function getMoyennePonderee($userId, $matiereId, $trimestre = null, $anneeScolaire = null)
    {
        $query = self::where('user_id', $userId)
                    ->where('matiere_id', $matiereId);
        
        if ($trimestre && $anneeScolaire) {
            $query->where('trimestre', $trimestre)
                  ->where('annee_scolaire', $anneeScolaire);
        }
        
        $notes = $query->get();
        
        if ($notes->isEmpty()) {
            return null;
        }
        
        $totalPoints = $notes->sum(function($note) {
            return $note->note_on_20 * $note->coefficient;
        });
        
        $totalCoefficients = $notes->sum('coefficient');
        
        return $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;
    }

    /**
     * Grouper les notes par type d'évaluation
     */
    public static function getNotesGroupedByEvaluation($userId, $matiereId, $trimestre = null, $anneeScolaire = null)
    {
        $query = self::where('user_id', $userId)
                    ->where('matiere_id', $matiereId)
                    ->orderBy('date_evaluation', 'desc');
        
        if ($trimestre && $anneeScolaire) {
            $query->where('trimestre', $trimestre)
                  ->where('annee_scolaire', $anneeScolaire);
        }
        
        return $query->get()->groupBy('type_evaluation');
    }

    /**
     * Obtenir les statistiques d'évaluation pour une matière
     */
    public static function getEvaluationStats($userId, $matiereId, $trimestre = null, $anneeScolaire = null)
    {
        $notes = self::getNotesGroupedByEvaluation($userId, $matiereId, $trimestre, $anneeScolaire);
        $stats = [];
        
        foreach ($notes as $typeEvaluation => $notesGroup) {
            $moyenne = $notesGroup->avg('note_on_20');
            $count = $notesGroup->count();
            $totalCoeff = $notesGroup->sum('coefficient');
            
            $stats[$typeEvaluation] = [
                'moyenne' => round($moyenne, 2),
                'count' => $count,
                'total_coefficient' => $totalCoeff,
                'notes' => $notesGroup
            ];
        }
        
        return $stats;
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
