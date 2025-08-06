<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'No autorizado');
        }

        // Comprobar que el usuario tiene rol y que coincide con el rol requerido
        if ($user->role && $user->role->name === $role) {
            return $next($request);
        }

        abort(403, 'No tienes permisos para acceder a esta sección.');
    }
}
