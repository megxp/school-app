<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    protected $fillable = [
        'user_id',
        'trimestre',
        'annee_scolaire',
        'moyenne_generale',
        'appreciation_generale',
        'is_published',
        'statut',
        'valide_par',
        'date_validation',
        'commentaire_validation',
        'fichier_pdf',
        'rang_classe',
        'moyenne_classe'
    ];

    protected $casts = [
        'moyenne_generale' => 'decimal:2',
        'moyenne_classe' => 'decimal:2',
        'is_published' => 'boolean',
        'date_validation' => 'datetime',
    ];

    /**
     * Relations
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bulletinMatieres()
    {
        return $this->hasMany(BulletinMatiere::class);
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    /**
     * Calculer et mettre à jour la moyenne générale
     */
    public function calculerMoyenneGenerale()
    {
        $bulletinMatieres = $this->bulletinMatieres()->with('matiere')->get();
        
        if ($bulletinMatieres->isEmpty()) {
            $this->moyenne_generale = null;
            $this->save();
            return null;
        }

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($bulletinMatieres as $bulletinMatiere) {
            if ($bulletinMatiere->moyenne_matiere !== null) {
                $coefficient = $bulletinMatiere->matiere->coefficient_matiere ?? 1;
                $totalPoints += $bulletinMatiere->moyenne_matiere * $coefficient;
                $totalCoefficients += $coefficient;
            }
        }

        $moyenneGenerale = $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : null;
        
        $this->moyenne_generale = $moyenneGenerale;
        $this->save();

        return $moyenneGenerale;
    }

    /**
     * Générer le bulletin pour un élève
     */
    public static function genererBulletin($userId, $trimestre, $anneeScolaire)
    {
        $user = User::find($userId);
        if (!$user || $user->role !== 'eleve') {
            return null;
        }

        // Créer ou récupérer le bulletin
        $bulletin = self::firstOrCreate([
            'user_id' => $userId,
            'trimestre' => $trimestre,
            'annee_scolaire' => $anneeScolaire
        ]);

        // Récupérer les matières du niveau de l'élève
        $matieres = Matiere::where('niveau', $user->niveau)->get();

        foreach ($matieres as $matiere) {
            $moyenne = $matiere->getMoyenneForUser($userId, $trimestre, $anneeScolaire);
            
            BulletinMatiere::updateOrCreate([
                'bulletin_id' => $bulletin->id,
                'matiere_id' => $matiere->id
            ], [
                'moyenne_matiere' => $moyenne
            ]);
        }

        // Calculer la moyenne générale
        $bulletin->calculerMoyenneGenerale();

        return $bulletin;
    }

    /**
     * Obtenir l'appréciation selon la moyenne
     */
    public function getAppreciationAutomatiqueAttribute()
    {
        if ($this->moyenne_generale === null) {
            return 'Non évalué';
        }

        if ($this->moyenne_generale >= 16) {
            return 'Très bien';
        } elseif ($this->moyenne_generale >= 14) {
            return 'Bien';
        } elseif ($this->moyenne_generale >= 12) {
            return 'Assez bien';
        } elseif ($this->moyenne_generale >= 10) {
            return 'Passable';
        } else {
            return 'Insuffisant';
        }
    }

    /**
     * Calculer le rang de l'élève dans sa classe
     */
    public function calculerRangClasse()
    {
        $user = $this->user;
        if (!$user) return null;

        // Récupérer tous les bulletins de la même classe, trimestre et année
        $bulletinsClasse = self::whereHas('user', function($query) use ($user) {
            $query->where('niveau', $user->niveau)
                  ->where('classe', $user->classe);
        })->where('trimestre', $this->trimestre)
          ->where('annee_scolaire', $this->annee_scolaire)
          ->whereNotNull('moyenne_generale')
          ->orderBy('moyenne_generale', 'desc')
          ->get();

        $rang = $bulletinsClasse->search(function($bulletin) {
            return $bulletin->id === $this->id;
        });

        return $rang !== false ? $rang + 1 : null;
    }

    /**
     * Calculer la moyenne de la classe
     */
    public function calculerMoyenneClasse()
    {
        $user = $this->user;
        if (!$user) return null;

        $moyenneClasse = self::whereHas('user', function($query) use ($user) {
            $query->where('niveau', $user->niveau)
                  ->where('classe', $user->classe);
        })->where('trimestre', $this->trimestre)
          ->where('annee_scolaire', $this->annee_scolaire)
          ->whereNotNull('moyenne_generale')
          ->avg('moyenne_generale');

        return $moyenneClasse ? round($moyenneClasse, 2) : null;
    }

    /**
     * Workflow de validation du bulletin
     */
    public function soumettrePourValidation()
    {
        if ($this->statut === 'brouillon') {
            $this->statut = 'en_attente';
            $this->save();
            return true;
        }
        return false;
    }

    public function valider($validateurId, $commentaire = null)
    {
        if ($this->statut === 'en_attente') {
            $this->statut = 'valide';
            $this->valide_par = $validateurId;
            $this->date_validation = now();
            $this->commentaire_validation = $commentaire;
            
            // Calculer rang et moyenne de classe
            $this->rang_classe = $this->calculerRangClasse();
            $this->moyenne_classe = $this->calculerMoyenneClasse();
            
            $this->save();
            return true;
        }
        return false;
    }

    public function verrouiller()
    {
        if ($this->statut === 'valide') {
            $this->statut = 'verrouille';
            $this->save();
            return true;
        }
        return false;
    }

    /**
     * Vérifier si le bulletin peut être modifié
     */
    public function peutEtreModifie()
    {
        return in_array($this->statut, ['brouillon', 'en_attente']);
    }

    /**
     * Obtenir le badge de statut
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'brouillon' => 'secondary',
            'en_attente' => 'warning',
            'valide' => 'success',
            'verrouille' => 'dark'
        ];

        return $badges[$this->statut] ?? 'secondary';
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatutLibelleAttribute()
    {
        $libelles = [
            'brouillon' => 'Brouillon',
            'en_attente' => 'En attente de validation',
            'valide' => 'Validé',
            'verrouille' => 'Verrouillé'
        ];

        return $libelles[$this->statut] ?? 'Inconnu';
    }
}
