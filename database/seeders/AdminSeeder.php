<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;  
use App\Models\User;  
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer le rôle admin
        $adminRole = Role::firstOrCreate(['nom_role' => 'admin']);

        // Créer l'admin (recherche par email unique; autres attributs à la création)
        User::firstOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name' => 'Admin Principal',
                // Le cast "hashed" sur le modèle User va hasher automatiquement ce mot de passe
                'password' => 'password',
                'role_id' => $adminRole->id,
            ]
        );
    }
}
