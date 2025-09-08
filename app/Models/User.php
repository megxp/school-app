<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'adresse',
        'niveau',
        'classe',
        'password_changed',
        'default_password'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'default_password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Relations
     */
    public function notes()     
    { 
        return $this->hasMany(\App\Models\Note::class); 
    }
    
    public function paiements() 
    { 
        return $this->hasMany(\App\Models\Paiement::class); 
    }
    
    public function fichiers()  
    { 
        return $this->hasMany(\App\Models\Fichier::class); 
    }

    /**
     * Scopes pour les rôles
     */
    public function scopeEleves($query)
    {
        return $query->where('role', 'eleve');
    }

    public function scopeEnseignants($query)
    {
        return $query->where('role', 'enseignant');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Calculer le total des paiements d'un élève
     */
    public function getTotalPaiementsAttribute()
    {
        return $this->paiements()->sum('montant');
    }

    /**
     * Vérifier si l'utilisateur est un élève
     */
    public function isEleve()
    {
        return $this->role === 'eleve';
    }

    /**
     * Vérifier si l'utilisateur est un enseignant
     */
    public function isEnseignant()
    {
        return $this->role === 'enseignant';
    }

    /**
     * Vérifier si l'utilisateur est un admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur doit changer son mot de passe
     */
    public function mustChangePassword()
    {
        return !$this->password_changed;
    }

    /**
     * Générer un mot de passe par défaut
     */
    public static function generateDefaultPassword()
    {
        return 'Ecole' . rand(1000, 9999);
    }

    /**
     * Obtenir le nom complet de la classe (niveau + classe)
     */
    public function getFullClasseAttribute()
    {
        if ($this->niveau && $this->classe) {
            return $this->niveau . $this->classe;
        }
        return null;
    }

    /**
     * Relation avec le modèle Eleve
     */
    public function eleve()
    {
        return $this->hasOne(\App\Models\Eleve::class);
    }

}
