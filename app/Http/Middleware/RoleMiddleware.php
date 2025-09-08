<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Vérifie si l'utilisateur connecté a le rôle requis.
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();

        if (!$user || $user->role !== $role) {
            // Option 1 : retour avec erreur 403
            abort(403, 'Accès refusé');

            // Option 2 : redirection vers la page d'accueil
            // return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
