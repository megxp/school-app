<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Cours;

class Classe extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom_classe', 'niveau'];

    // Une classe a plusieurs cours
    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
