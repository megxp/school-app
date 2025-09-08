<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormDataController extends Controller
{
    /**
     * Get classes by niveau
     */
    public function getClassesByNiveau($niveauId)
    {
        try {
            $classes = Classe::where('niveau_id', $niveauId)
                ->orderBy('libelle')
                ->get(['id', 'libelle as name']);

            return response()->json($classes);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la récupération des classes',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get students by class
     */
    public function getElevesByClasse($classeId)
    {
        try {
            $eleves = User::role('eleve')
                ->where('classe_id', $classeId)
                ->orderBy('nom')
                ->orderBy('prenom')
                ->get()
                ->map(function($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->nom_complet,
                        'matricule' => $user->matricule
                    ];
                });

            return response()->json($eleves);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la récupération des élèves',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get matieres by class
     */
    public function getMatieresByClasse($classeId)
    {
        try {
            $matieres = DB::table('matiere_classe')
                ->join('matieres', 'matiere_classe.matiere_id', '=', 'matieres.id')
                ->where('matiere_classe.classe_id', $classeId)
                ->select('matieres.id', 'matieres.nom as name')
                ->orderBy('matieres.nom')
                ->get();

            return response()->json($matieres);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la récupération des matières',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
