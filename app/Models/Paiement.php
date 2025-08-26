<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Paiement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'eleve_id',
        'montant',
        'mode_paiement',
        'reference_transaction',
        'solde_restant',
    ];

    public function eleve()
    {
        return $this->belongsTo(User::class, 'eleve_id');
    }
}
