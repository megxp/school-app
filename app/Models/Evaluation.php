<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Matiere;
use App\Models\Note;

class Evaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['titre', 'type', 'coefficient', 'matiere_id', 'date'];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
}
}
