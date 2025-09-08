<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CoursController extends Controller
{
    // Admin methods
    public function adminIndex()
    {
        $cours = Cours::with(['matiere', 'enseignant'])
            ->orderBy('date_publication', 'desc')
            ->paginate(15);
        
        return view('admin.cours.index', compact('cours'));
    }

    // Teacher methods
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'enseignant') {
            $cours = Cours::with('matiere')
                ->where('enseignant_id', $user->id)
                ->orderBy('date_publication', 'desc')
                ->paginate(10);
            
            return view('enseignant.cours.index', compact('cours'));
        }
        
        // Student view
        if ($user->role === 'eleve') {
            $cours = Cours::with(['matiere', 'enseignant'])
                ->active()
                ->forNiveau($user->niveau)
                ->when($user->classe, function($query) use ($user) {
                    return $query->where(function($q) use ($user) {
                        $q->forClasse($user->classe)->orWhereNull('classe');
                    });
                })
                ->orderBy('date_publication', 'desc')
                ->paginate(10);
            
            return view('student.cours.index', compact('cours'));
        }
        
        return redirect()->route('dashboard');
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant') {
            abort(403);
        }
        
        $matieres = Matiere::where('enseignant_id', $user->id)->get();
        $niveaux = ['CP', 'CE1', 'CE2', 'CM1', 'CM2', '6ème', '5ème', '4ème', '3ème'];
        
        return view('enseignant.cours.create', compact('matieres', 'niveaux'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant') {
            abort(403);
        }
        
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB max
            'matiere_id' => 'required|exists:matieres,id',
            'niveau' => 'required|string',
            'classe' => 'nullable|string',
        ]);

        // Vérifier que l'enseignant enseigne cette matière
        $matiere = Matiere::where('id', $request->matiere_id)
            ->where('enseignant_id', $user->id)
            ->firstOrFail();

        // Upload du fichier
        $file = $request->file('fichier');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('cours', $fileName, 'public');

        Cours::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'fichier_path' => $filePath,
            'fichier_nom' => $file->getClientOriginalName(),
            'fichier_type' => $file->getMimeType(),
            'fichier_taille' => $file->getSize(),
            'matiere_id' => $request->matiere_id,
            'enseignant_id' => $user->id,
            'niveau' => $request->niveau,
            'classe' => $request->classe,
        ]);

        return redirect()->route('enseignant.cours.index')->with('success', 'Cours ajouté avec succès.');
    }

    public function show(Cours $cour)
    {
        $user = Auth::user();
        
        // Vérifier les permissions
        if ($user->role === 'enseignant' && $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        if ($user->role === 'eleve') {
            // Vérifier que l'étudiant peut accéder à ce cours
            if (!$cour->is_active || 
                $cour->niveau !== $user->niveau || 
                ($cour->classe && $cour->classe !== $user->classe)) {
                abort(403);
            }
        }
        
        $viewName = $user->role === 'enseignant' ? 'enseignant.cours.show' : 'student.cours.show';
        return view($viewName, compact('cour'));
    }

    public function edit(Cours $cour)
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant' || $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        $matieres = Matiere::where('enseignant_id', $user->id)->get();
        $niveaux = ['CP', 'CE1', 'CE2', 'CM1', 'CM2', '6ème', '5ème', '4ème', '3ème'];
        
        return view('enseignant.cours.edit', compact('cour', 'matieres', 'niveaux'));
    }

    public function update(Request $request, Cours $cour)
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant' || $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'matiere_id' => 'required|exists:matieres,id',
            'niveau' => 'required|string',
            'classe' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Vérifier que l'enseignant enseigne cette matière
        $matiere = Matiere::where('id', $request->matiere_id)
            ->where('enseignant_id', $user->id)
            ->firstOrFail();

        $updateData = [
            'titre' => $request->titre,
            'description' => $request->description,
            'matiere_id' => $request->matiere_id,
            'niveau' => $request->niveau,
            'classe' => $request->classe,
            'is_active' => $request->has('is_active'),
        ];

        // Si un nouveau fichier est uploadé
        if ($request->hasFile('fichier')) {
            // Supprimer l'ancien fichier
            Storage::disk('public')->delete($cour->fichier_path);
            
            // Upload du nouveau fichier
            $file = $request->file('fichier');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('cours', $fileName, 'public');
            
            $updateData = array_merge($updateData, [
                'fichier_path' => $filePath,
                'fichier_nom' => $file->getClientOriginalName(),
                'fichier_type' => $file->getMimeType(),
                'fichier_taille' => $file->getSize(),
            ]);
        }

        $cour->update($updateData);

        return redirect()->route('enseignant.cours.index')->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Cours $cour)
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant' || $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        // Supprimer le fichier
        Storage::disk('public')->delete($cour->fichier_path);
        
        $cour->delete();
        
        return redirect()->route('enseignant.cours.index')->with('success', 'Cours supprimé avec succès.');
    }

    public function download(Cours $cour)
    {
        $user = Auth::user();
        
        // Vérifier les permissions
        if ($user->role === 'eleve') {
            if (!$cour->is_active || 
                $cour->niveau !== $user->niveau || 
                ($cour->classe && $cour->classe !== $user->classe)) {
                abort(403);
            }
            
            // Incrémenter le compteur de téléchargements
            $cour->incrementDownloads();
        } elseif ($user->role === 'enseignant' && $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        $filePath = storage_path('app/public/' . $cour->fichier_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'Fichier non trouvé.');
        }
        
        return response()->download($filePath, $cour->fichier_nom);
    }

    public function toggleStatus(Cours $cour)
    {
        $user = Auth::user();
        
        if ($user->role !== 'enseignant' || $cour->enseignant_id !== $user->id) {
            abort(403);
        }
        
        $cour->update(['is_active' => !$cour->is_active]);
        
        $status = $cour->is_active ? 'activé' : 'désactivé';
        return redirect()->back()->with('success', "Cours {$status} avec succès.");
    }
}
