<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (auth()->check()) {
            $user = auth()->user();
            
            // Vérifier si l'utilisateur doit changer son mot de passe
            if ($user->mustChangePassword()) {
                // Routes autorisées même si le mot de passe doit être changé
                $allowedRoutes = [
                    'password.change.form',
                    'password.change.update',
                    'logout',
                    'login.post'
                ];
                
                // Si la route actuelle n'est pas dans les routes autorisées
                if (!in_array($request->route()->getName(), $allowedRoutes)) {
                    return redirect()->route('password.change.form')
                        ->with('warning', 'Vous devez changer votre mot de passe par défaut avant de continuer.');
                }
            }
        }

        return $next($request);
    }
}
