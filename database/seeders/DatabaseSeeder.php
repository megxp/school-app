<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Créer l'utilisateur de test s'il n'existe pas
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Ajouter les seeders
        $this->call([
            FraisScolariteSeeder::class,
            UserSeeder::class, // S'assurer que les utilisateurs sont créés en premier
            CreateElevesFor6eASeeder::class, // Créer les élèves dans la table eleves
            NotesMatieresSeeder::class, // Créer les matières et les notes
        ]);
    }
}
