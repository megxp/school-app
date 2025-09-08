<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre', 
        'description', 
        'fichier', 
        'fichier_path', 
        'fichier_nom', 
        'fichier_type', 
        'fichier_taille',
        'matiere_id', 
        'enseignant_id',
        'niveau',
        'classe',
        'classe_id',
        'is_active',
        'nb_telechargements',
        'date_publication'
    ];

    protected $casts = [
        'date_publication' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(User::class, 'enseignant_id');
    }

    public function getFileUrl()
    {
        return Storage::url($this->fichier_path);
    }

    public function getFileSizeFormatted()
    {
        $bytes = $this->fichier_taille;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function incrementDownloads()
    {
        $this->increment('nb_telechargements');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForNiveau($query, $niveau)
    {
        return $query->where('niveau', $niveau);
    }

    public function scopeForClasse($query, $classe)
    {
        return $query->where('classe', $classe);
    }

    public function scopeForMatiere($query, $matiereId)
    {
        return $query->where('matiere_id', $matiereId);
    }
}
