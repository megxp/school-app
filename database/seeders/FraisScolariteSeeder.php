<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FraisScolarite;

class FraisScolariteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $frais = [
            [
                'libelle' => 'Frais d\'inscription',
                'montant' => 50000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => null,
            ],
            [
                'libelle' => 'Trimestre 1',
                'montant' => 75000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => '1',
            ],
            [
                'libelle' => 'Trimestre 2',
                'montant' => 75000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => '2',
            ],
            [
                'libelle' => 'Trimestre 3',
                'montant' => 75000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => '3',
            ],
            [
                'libelle' => 'Frais de transport',
                'montant' => 25000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => null,
            ],
            [
                'libelle' => 'Frais de cantine',
                'montant' => 30000,
                'annee_scolaire' => '2024-2025',
                'trimestre' => null,
            ],
        ];

        foreach ($frais as $fraisData) {
            FraisScolarite::create($fraisData);
        }
    }
}