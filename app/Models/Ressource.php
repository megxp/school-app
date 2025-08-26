<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Cours;

class Ressource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['cours_id', 'type', 'fichier_url'];

    public function cours()
    {
        return $this->belongsTo(Cours::class);
    }
}
