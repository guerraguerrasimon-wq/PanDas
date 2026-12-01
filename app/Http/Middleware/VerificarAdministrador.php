<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Also supports the legacy session auth used by the current login controller.
        $roleId = $user?->rol_id ?? $request->session()->get('rol_id');
        $roleName = $roleId
            ? DB::table('roles')->where('id', $roleId)->value('nombre')
            : null;
        $isAdmin = ($user && method_exists($user, 'isAdmin') && $user->isAdmin())
            || strtolower((string) $roleName) === 'administrador'
            || $request->session()->get('rol') === 'administrador';

        abort_unless($isAdmin, 403, 'Acceso exclusivo para administradores.');

        return $next($request);
    }
}
