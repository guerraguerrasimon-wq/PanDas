<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarCliente
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $roleName = $user?->rol_id
            ? DB::table('roles')->where('id', $user->rol_id)->value('nombre') : null;
        $isAdmin = $request->session()->get('rol') === 'administrador'
            || ($user && method_exists($user, 'isAdmin') && $user->isAdmin())
            || str_contains(strtolower((string) $roleName), 'admin');
        abort_unless($user && ! $isAdmin, 403);

        return $next($request);
    }
}
