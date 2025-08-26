<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Role extends Model
{
    use HasFactory;

     protected $table = 'roles'; 

    protected $fillable = ['nom_role'];

    // Un rôle a plusieurs utilisateurs
    public function users()
    {
        return $this->hasMany(\App\Models\User::class);
    }
}
