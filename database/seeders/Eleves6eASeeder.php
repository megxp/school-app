<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Classe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Eleves6eASeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Vider les utilisateurs élèves existants (optionnel, à utiliser avec précaution)
        // User::where('role', 'eleve')->delete();
        
        // Réactiver les contraintes
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Récupérer ou créer la classe 6eA
        $classe = Classe::firstOrCreate(
            ['nom' => '6eA'],
            ['niveau' => '6e']
        );

        // Liste des prénoms pour générer des élèves
        $prenoms = [
            'Jean', 'Marie', 'Pierre', 'Sophie', 'Thomas', 'Julie', 'Nicolas', 'Camille',
            'Alexandre', 'Laura', 'Antoine', 'Manon', 'Quentin', 'Chloé', 'Maxime', 'Emma',
            'Lucas', 'Léa', 'Hugo', 'Clara', 'Enzo', 'Inès', 'Louis', 'Sarah',
            'Gabriel', 'Léonie', 'Raphaël', 'Zoé', 'Arthur', 'Louise'
        ];

        $noms = [
            'Dupont', 'Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit',
            'Durand', 'Leroy', 'Moreau', 'Simon', 'Laurent', 'Lefebvre', 'Michel', 'Garcia',
            'David', 'Bertrand', 'Roux', 'Vincent', 'Fournier', 'Morel', 'Girard', 'Andre'
        ];

        $eleves = [];
        
        // Créer 20 élèves
        for ($i = 0; $i < 20; $i++) {
            $prenom = $prenoms[array_rand($prenoms)];
            $nom = $noms[array_rand($noms)];
            $email = strtolower($prenom . '.' . $nom . ($i > 0 ? $i : '') . '@ecole.fr');
            $email = str_replace(' ', '', $email); // Enlever les espaces
            
            // Vérifier si l'élève existe déjà
            if (!User::where('email', $email)->exists()) {
                $eleves[] = [
                    'name' => $prenom . ' ' . $nom,
                    'email' => $email,
                    'password' => Hash::make('password'), // Mot de passe par défaut
                    'email_verified_at' => now(),
                    'remember_token' => Str::random(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insérer les élèves en une seule requête pour plus d'efficacité
        if (!empty($eleves)) {
            User::insert($eleves);
            $this->command->info(count($eleves) . ' élèves créés avec succès dans la classe 6eA.');
        } else {
            $this->command->info('Aucun nouvel élève à créer.');
        }
    }
}
