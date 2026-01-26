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
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Vérifie si l'utilisateur est connecté
        if (!$request->user()) {
            abort(403, 'Non authentifié.');
        }

        // 2. Vérifie si son rôle correspond à l'un des rôles attendus
        // Les rôles peuvent être passés comme arguments multiples : role:admin,manager
        if (!in_array($request->user()->role, $roles)) {
            abort(403, "Erreur de rôle : Votre rôle est '" . $request->user()->role . "' mais l'un des rôles suivants est requis : " . implode(', ', $roles));
        }

        return $next($request);
    }
}
