<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Cours;
use App\Models\Paiement;
use App\Models\Note;
use App\Models\Matiere;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Si c'est un admin -> dashboard admin
        if ($user->role === 'admin') {
            $stats = $this->getAdminStats();
            return view('dashboard', compact('user', 'stats'));
        }

        // Si c'est un enseignant
        if ($user->role === 'enseignant') {
            $stats = $this->getTeacherStats($user);
            $classes = $this->getTeacherClasses($user);
            $documents = $this->getTeacherDocuments($user);
            $grades = $this->getTeacherGrades($user);
            $subjects = $this->getTeacherSubjects($user);
            
            return view('dashboard', compact('user', 'stats', 'classes', 'documents', 'grades', 'subjects'));
        }

        // Si c'est un élève
        if ($user->role === 'eleve') {
            $stats = $this->getStudentStats($user);
            $notes = $this->getStudentNotes($user);
            $documents = $this->getStudentDocuments($user);
            $payments = $this->getStudentPayments($user);
            $subjects = $this->getStudentSubjects($user);
            $recent_notes = $this->getRecentNotes($user);
            $recent_documents = $this->getRecentDocuments($user);
            
            return view('dashboard', compact('user', 'stats', 'notes', 'documents', 'payments', 'subjects', 'recent_notes', 'recent_documents'));
        }

        // Vue générique si le rôle n'est pas défini
        return view('dashboard', compact('user'));
    }
    
    private function getAdminStats()
    {
        return [
            'users_count' => User::count(),
            'students_count' => User::where('role', 'eleve')->count(),
            'teachers_count' => User::where('role', 'enseignant')->count(),
            'documents_count' => Cours::count(),
        ];
    }
    
    private function getTeacherStats($user)
    {
        return [
            'classes_count' => User::where('role', 'eleve')
                ->whereNotNull('niveau')
                ->whereNotNull('classe')
                ->select(DB::raw('CONCAT(niveau, classe) as classe_complete'))
                ->distinct()
                ->count(),
            'students_count' => User::where('role', 'eleve')->count(),
            'documents_count' => Cours::where('enseignant_id', $user->id)->count(),
            'subjects_count' => Matiere::where('enseignant_id', $user->id)->count(),
        ];
    }
    
    private function getTeacherClasses($user)
    {
        return User::where('role', 'eleve')
            ->whereNotNull('niveau')
            ->whereNotNull('classe')
            ->select('niveau', 'classe', DB::raw('COUNT(*) as students_count'))
            ->groupBy('niveau', 'classe')
            ->get();
    }
    
    private function getTeacherDocuments($user)
    {
        return Cours::where('enseignant_id', $user->id)
            ->with('matiere')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($document) {
                $document->matiere = $document->matiere ? $document->matiere->nom : 'Non définie';
                return $document;
            });
    }
    
    private function getTeacherGrades($user)
    {
        return collect(); // À implémenter quand le système de notes sera prêt
    }
    
    private function getTeacherSubjects($user)
    {
        return Matiere::where('enseignant_id', $user->id)
            ->pluck('nom')
            ->toArray();
    }
    
    private function getStudentStats($user)
    {
        $notes = Note::where('user_id', $user->id)->get();
        $averageGrade = $notes->avg('note') ?? 0;
        
        $payments = Paiement::where('user_id', $user->id)->get();
        $paymentStatus = $payments->isEmpty() ? 'warning' : ($payments->where('statut', 'paye')->count() === $payments->count() ? 'success' : 'warning');
        
        return [
            'average_grade' => $averageGrade,
            'notes_count' => $notes->count(),
            'documents_count' => Cours::where('niveau', $user->niveau)
                ->where('classe', $user->classe)
                ->where('is_active', true)
                ->count(),
            'payment_status' => $paymentStatus,
        ];
    }
    
    private function getStudentNotes($user)
    {
        return Note::where('user_id', $user->id)
            ->with('matiere')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($note) {
                $note->matiere = $note->matiere ? $note->matiere->nom : 'Non définie';
                return $note;
            });
    }
    
    private function getStudentDocuments($user)
    {
        return Cours::where('niveau', $user->niveau)
            ->where('classe', $user->classe)
            ->where('is_active', true)
            ->with('matiere')
            ->orderBy('date_publication', 'desc')
            ->get()
            ->map(function($document) {
                $document->matiere = $document->matiere ? $document->matiere->nom : 'Non définie';
                return $document;
            });
    }
    
    private function getStudentPayments($user)
    {
        return Paiement::where('user_id', $user->id)
            ->with('fraisScolarite')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    private function getStudentSubjects($user)
    {
        // Récupérer les matières à partir des cours
        $coursSubjects = Cours::where('niveau', $user->niveau)
            ->where('classe', $user->classe)
            ->where('is_active', true)
            ->with('matiere')
            ->get()
            ->pluck('matiere.nom')
            ->filter()
            ->unique()
            ->values()
            ->toArray();
            
        // Récupérer les matières à partir des notes
        $noteSubjects = Note::where('user_id', $user->id)
            ->with('matiere')
            ->get()
            ->pluck('matiere.nom')
            ->filter()
            ->unique()
            ->values()
            ->toArray();
            
        // Fusionner et dédoublonner les tableaux
        return array_unique(array_merge($coursSubjects, $noteSubjects));
    }
    
    private function getRecentNotes($user)
    {
        return Note::where('user_id', $user->id)
            ->with('matiere')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($note) {
                $note->matiere = $note->matiere ? $note->matiere->nom : 'Non définie';
                return $note;
            });
    }
    
    private function getRecentDocuments($user)
    {
        return Cours::where('niveau', $user->niveau)
            ->where('classe', $user->classe)
            ->where('is_active', true)
            ->orderBy('date_publication', 'desc')
            ->limit(5)
            ->get();
    }

    // Stats réservées uniquement à l'admin
    public function stats()
    {
        $user = auth()->user();

        if ($user->role !== 'admin') {
            abort(403, 'Accès refusé'); // Empêche un non-admin d'y accéder
        }

        $usersCount = User::count();
        $coursCount = Cours::count();
        $paiementsCount = Paiement::count();
        $paiementsTotal = Paiement::sum('montant');

        return view('admin.stats', compact(
            'usersCount',
            'coursCount',
            'paiementsCount',
            'paiementsTotal'
        ));
    }
}
