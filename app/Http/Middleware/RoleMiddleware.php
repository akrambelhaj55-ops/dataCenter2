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
    public function handle(Request $request, Closure $next, string $role): Response
{
    // 1. Vérifie si l'utilisateur est connecté
    // 2. Vérifie si son rôle correspond à celui attendu
   
if (!$request->user() || $request->user()->role !== $role) {
   
    abort(403, "Erreur de rôle : Votre rôle est '" . ($request->user()->role ?? 'aucun') . "' mais '" . $role . "' est requis.");
}

    return $next($request);
}
}
