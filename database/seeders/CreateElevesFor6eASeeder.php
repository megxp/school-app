<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Classe;
use App\Models\Eleve;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateElevesFor6eASeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clé étrangère
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Vider la table des élèves (optionnel, à utiliser avec précaution)
        // Eleve::truncate();
        
        // Réactiver les contraintes
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Récupérer ou créer la classe 6eA
        $classe = Classe::firstOrCreate(
            ['nom' => '6eA'],
            ['niveau' => '6e']
        );

        // Récupérer les utilisateurs élèves existants
        $users = User::where('role', 'eleve')
            ->whereDoesntHave('eleve') // Ne prendre que les utilisateurs sans élève associé
            ->take(20) // Limiter à 20 élèves
            ->get();

        if ($users->isEmpty()) {
            $this->command->warn("Aucun utilisateur élève disponible sans élève associé.");
            return;
        }

        $eleves = [];
        
        foreach ($users as $user) {
            $eleves[] = [
                'matricule' => 'ELEVE' . strtoupper(Str::random(8)),
                'nom' => $user->name,
                'prenom' => explode(' ', $user->name)[0], // Prendre le premier mot du nom comme prénom
                'date_naissance' => now()->subYears(rand(10, 12))->subMonths(rand(0, 11))->format('Y-m-d'),
                'classe_id' => $classe->id,
                'user_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insérer les élèves en une seule requête pour plus d'efficacité
        if (!empty($eleves)) {
            Eleve::insert($eleves);
            $this->command->info(count($eleves) . ' élèves créés avec succès dans la classe 6eA.');
        } else {
            $this->command->info('Aucun nouvel élève à créer.');
        }
    }
}
