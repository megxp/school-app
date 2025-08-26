<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Ressource;
use App\Models\Matiere;
use App\Models\Classe;
class Cours extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['titre', 'description', 'enseignant_id', 'matiere_id', 'classe_id', 'date_ajout'];

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function ressources()
    {
        return $this->hasMany(Ressource::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }
}
