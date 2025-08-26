<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Evaluation;

class Note extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = ['eleve_id', 'evaluation_id', 'valeur'];

    public function eleve()
    {
        return $this->belongsTo(User::class, 'eleve_id');
    }

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }
}
