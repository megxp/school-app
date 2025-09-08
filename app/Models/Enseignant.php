<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'telephone'];

    public function matieres()
    {
        return $this->hasMany(Matiere::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

