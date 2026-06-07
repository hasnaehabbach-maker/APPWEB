<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Les rôles autorisés à passer (ex: admin, chef)
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Vérifier si l'utilisateur est bien connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // 2. Vérifier si le rôle de l'utilisateur fait partie des rôles autorisés
        $userRole = auth()->user()->role;
        if (in_array($userRole, $roles)) {
            return $next($request); // Accès autorisé !
        }

        // 3. Si le rôle n'est pas autorisé, bloquer avec une erreur 403
        abort(403, "Action non autorisée. Vous n'avez pas les permissions nécessaires pour accéder à cette page.");
    }
}