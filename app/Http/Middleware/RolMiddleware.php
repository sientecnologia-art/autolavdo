<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RolMiddleware
{
    /**
     * Maneja la verificación de rol del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $rol
     * @return mixed
     */
   public function handle($request, Closure $next, ...$roles)
{
    if (!Auth::check()) {
        return redirect('/login');
    }

    $userRol = strtolower(Auth::user()->rol);
    $roles = array_map('strtolower', $roles);

    if (!in_array($userRol, $roles)) {
        return redirect('/dashboard')->with('error', 'No tienes permisos para acceder a esta sección.');
    }

    return $next($request);
}
}
