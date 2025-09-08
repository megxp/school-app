<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Cours;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EnseignantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'enseignant') {
                abort(403, 'Accès réservé aux enseignants');
            }
            return $next($request);
        });
    }

    /**
     * Liste des classes de l'enseignant
     */
    public function classes()
    {
        $enseignant = Auth::user();
        
        // Récupérer les matières enseignées par cet enseignant
        $matieres = Matiere::where('enseignant_id', $enseignant->id)->get();
        
        // Récupérer les classes uniques (niveau + classe) des élèves ayant des notes dans ces matières
        $classes = collect();
        
        foreach ($matieres as $matiere) {
            $studentsInClass = User::where('role', 'eleve')
                ->where('niveau', $matiere->niveau)
                ->select('niveau', 'classe')
                ->distinct()
                ->get();
                
            foreach ($studentsInClass as $student) {
                $key = $student->niveau . $student->classe;
                if (!$classes->has($key)) {
                    $studentCount = User::where('role', 'eleve')
                        ->where('niveau', $student->niveau)
                        ->where('classe', $student->classe)
                        ->count();
                        
                    $documentCount = Cours::where('enseignant_id', $enseignant->id)
                        ->where('niveau', $student->niveau)
                        ->where('classe', $student->classe)
                        ->count();
                        
                    $noteCount = Note::whereHas('matiere', function($query) use ($enseignant) {
                        $query->where('enseignant_id', $enseignant->id);
                    })->whereHas('user', function($query) use ($student) {
                        $query->where('niveau', $student->niveau)
                              ->where('classe', $student->classe);
                    })->count();
                    
                    $classes->put($key, (object)[
                        'niveau' => $student->niveau,
                        'classe' => $student->classe,
                        'students_count' => $studentCount,
                        'documents_count' => $documentCount,
                        'notes_count' => $noteCount
                    ]);
                }
            }
        }
        
        // Statistiques générales
        $stats = [
            'total_classes' => $classes->count(),
            'total_students' => User::where('role', 'eleve')
                ->whereIn('niveau', $matieres->pluck('niveau'))
                ->count(),
            'total_documents' => Cours::where('enseignant_id', $enseignant->id)->count(),
            'total_notes' => Note::whereHas('matiere', function($query) use ($enseignant) {
                $query->where('enseignant_id', $enseignant->id);
            })->count()
        ];
        
        return view('enseignant.classes.index', compact('classes', 'stats'));
    }

    /**
     * Détails d'une classe spécifique
     */
    public function showClass($niveau, $classe)
    {
        $enseignant = Auth::user();
        
        // Vérifier que l'enseignant a des matières pour ce niveau
        $matieres = Matiere::where('enseignant_id', $enseignant->id)
            ->where('niveau', $niveau)
            ->get();
            
        if ($matieres->isEmpty()) {
            abort(403, 'Vous n\'enseignez pas dans cette classe');
        }
        
        // Récupérer les élèves de cette classe
        $students = User::where('role', 'eleve')
            ->where('niveau', $niveau)
            ->where('classe', $classe)
            ->get()
            ->map(function($student) use ($matieres) {
                // Calculer la moyenne de l'élève pour les matières de cet enseignant
                $notes = Note::where('user_id', $student->id)
                    ->whereIn('matiere_id', $matieres->pluck('id'))
                    ->get();
                    
                $average = 0;
                $latestGrade = null;
                $latestGradeDate = null;
                
                if ($notes->count() > 0) {
                    $totalPoints = 0;
                    $totalCoefficients = 0;
                    
                    foreach ($notes as $note) {
                        $noteOn20 = ($note->valeur / $note->note_sur) * 20;
                        $totalPoints += $noteOn20 * $note->coefficient;
                        $totalCoefficients += $note->coefficient;
                    }
                    
                    if ($totalCoefficients > 0) {
                        $average = round($totalPoints / $totalCoefficients, 2);
                    }
                    
                    $latestNote = $notes->sortByDesc('date_evaluation')->first();
                    if ($latestNote) {
                        $latestGrade = ($latestNote->valeur / $latestNote->note_sur) * 20;
                        $latestGradeDate = $latestNote->date_evaluation;
                    }
                }
                
                $student->average = $average;
                $student->latest_grade = $latestGrade;
                $student->latest_grade_date = $latestGradeDate;
                
                return $student;
            });
            
        // Récupérer les documents de cours pour cette classe
        $documents = Cours::where('enseignant_id', $enseignant->id)
            ->where('niveau', $niveau)
            ->where(function($query) use ($classe) {
                $query->where('classe', $classe)
                      ->orWhereNull('classe');
            })
            ->with('matiere')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Récupérer les notes pour cette classe groupées par matière et type d'évaluation
        $notes = Note::whereHas('user', function($query) use ($niveau, $classe) {
            $query->where('niveau', $niveau)
                  ->where('classe', $classe);
        })->whereHas('matiere', function($query) use ($enseignant) {
            $query->where('enseignant_id', $enseignant->id);
        })->with(['user', 'matiere'])
        ->orderBy('date_evaluation', 'desc')
        ->get();
        
        // Grouper les notes par matière puis par type d'évaluation
        $notesBySubject = [];
        foreach ($notes as $note) {
            $matiereName = $note->matiere->nom;
            $typeEvaluation = $note->type_evaluation;
            
            if (!isset($notesBySubject[$matiereName])) {
                $notesBySubject[$matiereName] = [];
            }
            
            if (!isset($notesBySubject[$matiereName][$typeEvaluation])) {
                $notesBySubject[$matiereName][$typeEvaluation] = collect();
            }
            
            $notesBySubject[$matiereName][$typeEvaluation]->push($note);
        }
        
        // Liste des matières enseignées
        $subjects = $matieres->pluck('nom')->toArray();
        
        // Moyenne générale de la classe
        $average = $students->avg('average');
        
        return view('enseignant.classes.show', compact(
            'niveau', 'classe', 'students', 'documents', 'notes', 'subjects', 'average', 'notesBySubject'
        ));
    }

    /**
     * Ajouter une note pour un élève
     */
    public function addGrade(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'matiere' => 'required|string',
            'note' => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|numeric|min:1|max:5',
            'type' => 'required|string',
            'commentaire' => 'nullable|string'
        ]);
        
        $enseignant = Auth::user();
        $student = User::findOrFail($request->student_id);
        
        // Vérifier que l'enseignant enseigne cette matière pour ce niveau
        $matiere = Matiere::where('enseignant_id', $enseignant->id)
            ->where('nom', $request->matiere)
            ->where('niveau', $student->niveau)
            ->first();
            
        if (!$matiere) {
            return back()->with('error', 'Vous n\'enseignez pas cette matière pour ce niveau');
        }
        
        // Créer la note
        Note::create([
            'user_id' => $student->id,
            'matiere_id' => $matiere->id,
            'valeur' => $request->note,
            'note_sur' => 20,
            'coefficient' => $request->coefficient,
            'type_evaluation' => $request->type,
            'commentaire' => $request->commentaire,
            'date_evaluation' => now(),
            'trimestre' => $this->getCurrentTrimestre(),
            'annee_scolaire' => $this->getCurrentAnneeScolaire()
        ]);
        
        return back()->with('success', 'Note ajoutée avec succès pour ' . $student->name);
    }

    /**
     * Modifier une note
     */
    public function updateGrade(Request $request, $gradeId)
    {
        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|numeric|min:1|max:5',
            'type' => 'required|string',
            'commentaire' => 'nullable|string'
        ]);
        
        $enseignant = Auth::user();
        
        $note = Note::whereHas('matiere', function($query) use ($enseignant) {
            $query->where('enseignant_id', $enseignant->id);
        })->findOrFail($gradeId);
        
        $note->update([
            'valeur' => $request->note,
            'coefficient' => $request->coefficient,
            'type_evaluation' => $request->type,
            'commentaire' => $request->commentaire
        ]);
        
        return back()->with('success', 'Note modifiée avec succès');
    }

    /**
     * Supprimer une note
     */
    public function deleteGrade($gradeId)
    {
        $enseignant = Auth::user();
        
        $note = Note::whereHas('matiere', function($query) use ($enseignant) {
            $query->where('enseignant_id', $enseignant->id);
        })->findOrFail($gradeId);
        
        $studentName = $note->user->name;
        $note->delete();
        
        return back()->with('success', 'Note supprimée avec succès pour ' . $studentName);
    }

    /**
     * Obtenir le trimestre actuel
     */
    private function getCurrentTrimestre()
    {
        $month = now()->month;
        
        if ($month >= 9 && $month <= 12) {
            return '1er';
        } elseif ($month >= 1 && $month <= 3) {
            return '2e';
        } else {
            return '3e';
        }
    }

    /**
     * Obtenir l'année scolaire actuelle
     */
    private function getCurrentAnneeScolaire()
    {
        $year = now()->year;
        $month = now()->month;
        
        if ($month >= 9) {
            return $year . '-' . ($year + 1);
        } else {
            return ($year - 1) . '-' . $year;
        }
    }
}
