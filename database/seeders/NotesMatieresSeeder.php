<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Classe;
use App\Models\Eleve;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotesMatieresSeeder extends Seeder
{
    public function run()
    {
        // Désactiver les contraintes de clé étrangère
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Vider les tables
        DB::table('notes')->truncate();
        DB::table('matieres')->truncate();
        
        // Réactiver les contraintes
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Créer la classe 6eA si elle n'existe pas
        $classe = Classe::firstOrCreate(
            ['nom' => '6eA'],
            ['niveau' => '6e']
        );

        // Matières pour la 6e
        $matieres = [
            ['nom' => 'Mathématiques', 'coefficient_matiere' => 4, 'niveau' => '6e'],
            ['nom' => 'Français', 'coefficient_matiere' => 4, 'niveau' => '6e'],
            ['nom' => 'Anglais', 'coefficient_matiere' => 3, 'niveau' => '6e'],
            ['nom' => 'Histoire-Géographie', 'coefficient_matiere' => 2, 'niveau' => '6e'],
            ['nom' => 'Sciences', 'coefficient_matiere' => 3, 'niveau' => '6e'],
            ['nom' => 'EPS', 'coefficient_matiere' => 2, 'niveau' => '6e'],
            ['nom' => 'Arts Plastiques', 'coefficient_matiere' => 1, 'niveau' => '6e'],
            ['nom' => 'Musique', 'coefficient_matiere' => 1, 'niveau' => '6e'],
        ];

        // Créer les matières
        $matiereIds = [];
        foreach ($matieres as $matiereData) {
            $matiere = Matiere::create($matiereData);
            $matiereIds[] = $matiere->id;
        }

        // Récupérer les élèves de 6eA
        $eleves = Eleve::where('classe_id', $classe->id)->get();

        if ($eleves->isEmpty()) {
            $this->command->warn("Aucun élève trouvé dans la classe 6eA. Veuillez d'abord créer des élèves dans cette classe.");
            return;
        }

        // Types d'évaluations
        $types = ['devoir', 'interrogation', 'participation', 'examen'];
        
        // Périodes d'évaluation
        $periodes = [
            '1er Trimestre',
            '2ème Trimestre',
            '3ème Trimestre'
        ];

        // Pour chaque élève
        foreach ($eleves as $eleve) {
            // Pour chaque matière
            foreach ($matiereIds as $matiereId) {
                // Pour chaque période
                foreach ($periodes as $periode) {
                    // Générer 3 à 5 notes par matière et par période
                    $nbNotes = rand(3, 5);
                    
                    for ($i = 0; $i < $nbNotes; $i++) {
                        Note::create([
                            'user_id' => $eleve->user_id,
                            'matiere_id' => $matiereId,
                            'valeur' => rand(5, 20) + (rand(0, 9) / 10), // Note entre 5.0 et 20.0
                            'coefficient' => rand(1, 3),
                            'type_evaluation' => $types[array_rand($types)],
                            'date_evaluation' => now()->subMonths(rand(1, 6))->subDays(rand(1, 30))->format('Y-m-d'),
                            'note_sur' => 20.00,
                            'observation' => $this->getRandomCommentaire(),
                        ]);
                    }
                }
            }
        }

        $this->command->info('Données de test pour les notes et matières créées avec succès !');
    }

    /**
     * Retourne un commentaire aléatoire
     */
    private function getRandomCommentaire()
    {
        $commentaires = [
            'Très bon travail',
            'Peut mieux faire',
            'Excellent !',
            'Attention à la présentation',
            'Bonne participation',
            'À revoir',
            'Très satisfaisant',
            'En progrès',
            'Félicitations !',
            'Doit faire des efforts',
        ];

        return $commentaires[array_rand($commentaires)];
    }
}
