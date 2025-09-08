<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // Liste des utilisateurs
    public function index()
    {
        $users = User::orderByRaw("
            CASE role 
                WHEN 'admin' THEN 1 
                WHEN 'enseignant' THEN 2 
                WHEN 'eleve' THEN 3 
                ELSE 4 
            END
        ")
        ->orderByRaw("
            CASE niveau 
                WHEN '6ème' THEN 1 
                WHEN '5ème' THEN 2 
                WHEN '4ème' THEN 3 
                WHEN '3ème' THEN 4 
                WHEN '2nde' THEN 5 
                WHEN '1ère' THEN 6 
                WHEN 'Tle' THEN 7 
                ELSE 8 
            END
        ")
        ->orderBy('classe')
        ->orderBy('name')
        ->get();
        
        return view('admin.users.index', compact('users'));
    }

    // Formulaire création
    public function create()
    {
        $roles = ['admin', 'enseignant', 'eleve'];
        $niveaux = ['6e', '5e', '4e', '3e', '2nde', '1ere', 'Tle'];
        $classes = ['A', 'B', 'C', 'D'];
        
        return view('admin.users.create', compact('roles', 'niveaux', 'classes'));
    }

    // Sauvegarde utilisateur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,enseignant,eleve',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
            'niveau' => 'nullable|string|max:10',
            'classe' => 'nullable|string|max:5',
        ]);

        // Générer un mot de passe par défaut
        $defaultPassword = User::generateDefaultPassword();
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($defaultPassword),
            'role' => $request->role,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
            'niveau' => $request->niveau,
            'classe' => $request->classe,
            'password_changed' => false,
            'default_password' => $defaultPassword,
        ]);

        // Envoyer un email avec les informations de connexion (optionnel)
        try {
            $this->sendWelcomeEmail($user, $defaultPassword);
        } catch (\Exception $e) {
            // Log l'erreur mais continue le processus
            \Log::warning('Erreur envoi email: ' . $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', 
            "Utilisateur créé avec succès. Mot de passe par défaut: {$defaultPassword}");
    }

    /**
     * Envoyer un email de bienvenue avec les informations de connexion
     */
    private function sendWelcomeEmail($user, $defaultPassword)
    {
        // Cette méthode peut être implémentée plus tard avec un système d'email
        // Pour l'instant, on stocke juste le mot de passe par défaut
    }

    // Formulaire édition
    public function edit(User $user)
    {
        $roles = ['admin', 'enseignant', 'eleve'];
        $niveaux = ['6e', '5e', '4e', '3e', '2nde', '1ere', 'Tle'];
        $classes = ['A', 'B', 'C', 'D'];
        
        return view('admin.users.edit', compact('user', 'roles', 'niveaux', 'classes'));
    }

    // Mise à jour utilisateur
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,enseignant,eleve',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
            'niveau' => 'nullable|string|max:10',
            'classe' => 'nullable|string|max:5',
        ]);

        $updateData = $request->only(['name', 'email', 'role', 'telephone', 'adresse', 'niveau', 'classe']);

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
            $updateData['password_changed'] = true;
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour.');
    }

    // Supprimer utilisateur
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé.');
    }

    // Réinitialiser le mot de passe
    public function resetPassword(User $user)
    {
        $defaultPassword = User::generateDefaultPassword();
        
        $user->update([
            'password' => Hash::make($defaultPassword),
            'password_changed' => false,
            'default_password' => $defaultPassword,
        ]);

        return redirect()->route('admin.users.index')->with('success', 
            "Mot de passe réinitialisé. Nouveau mot de passe: {$defaultPassword}");
    }
}
