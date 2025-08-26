<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Evaluation;

class Matiere extends Model
{
     use HasFactory, SoftDeletes;

    protected $fillable = ['nom_matiere', 'enseignant_id'];

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
