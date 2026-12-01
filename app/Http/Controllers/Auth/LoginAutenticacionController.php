<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginAutenticacionController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión o redirige al HOME si ya hay sesión.
     */
    public function mostrarFormulario(Request $request)
    {
        if (Auth::check() || $request->session()->has('rol')) {
            return $request->session()->get('rol') === 'administrador'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('client.dashboard');
        }

        return view('auth.LoginAutenticacion');
    }

    /**
     * Valida credenciales, guarda el rol en sesión y redirige siempre al HOME.
     */
    public function iniciarSesion(Request $request)
    {
        // Permite recibir tanto "email" (formulario actual) como "correo"
        if (! $request->filled('email') && $request->filled('correo')) {
            $request->merge(['email' => $request->input('correo')]);
        }

        $datos = $request->validate([
            'nombre' => ['sometimes', 'nullable', 'string', 'max:80', 'not_regex:/[0-9]/'],
            'name'   => ['sometimes', 'nullable', 'string', 'max:80', 'not_regex:/[0-9]/'],
            'email'  => [
                'required',
                'email',
                'regex:/@(gmail|hotmail)/i',
                'regex:/\.com/i',
            ],
            'password' => ['required', 'string'],
        ], [
            'nombre.not_regex'  => 'El nombre no puede contener números (0-9).',
            'name.not_regex'    => 'El nombre no puede contener números (0-9).',
            'email.required'    => 'Ingresa tu correo.',
            'email.email'       => 'Ingresa un correo válido.',
            'email.regex'       => 'El correo debe contener @gmail o @hotmail y .com.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        // Carga de respaldo si Composer no ha cargado el modelo todavía.
        if (! class_exists(\App\Models\User::class) && file_exists(app_path('Models/User.php'))) {
            require_once app_path('Models/User.php');
        }

        $credenciales = [
            'correo'   => $datos['email'],
            'password' => $datos['password'],
            'activo'   => 1,
        ];

        $autenticado = false;
        $usuario = null;

        if (class_exists(\App\Models\User::class) && Auth::attempt($credenciales)) {
            $autenticado = true;
            $usuario = Auth::user();
        } else {
            // Respaldo directo sobre tabla usuarios si el modelo aún no está mapeado
            $registro = DB::table('usuarios')
                ->where('correo', $datos['email'])
                ->where('activo', 1)
                ->first();

            if ($registro && Hash::check($datos['password'], $registro->password_hash)) {
                $usuario = class_exists(\App\Models\User::class)
                    ? \App\Models\User::find($registro->id)
                    : null;
                if ($usuario) {
                    Auth::login($usuario);
                    $autenticado = true;
                }
            }
        }

        if ($autenticado && $usuario) {
            $rolNombre = DB::table('roles')
                ->where('id', $usuario->rol_id ?? null)
                ->value('nombre');

            $rol = ((int) ($usuario->rol_id ?? 0) === 1 || str_contains(strtolower((string) $rolNombre), 'admin'))
                ? 'administrador'
                : 'cliente';

            $request->session()->regenerate();
            $request->session()->put([
                'rol'            => $rol,
                'usuario_id'     => $usuario->id,
                'usuario_correo' => $usuario->correo ?? $datos['email'],
                'usuario_nombre' => trim(($usuario->nombres ?? '') . ' ' . ($usuario->apellidos ?? '')),
            ]);

            return $rol === 'administrador'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('client.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Las credenciales no coinciden.'])
            ->onlyInput('email');
    }

    /**
     * Cierra la sesión actual y redirige al HOME.
     */
    public function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['rol', 'usuario_id', 'usuario_correo', 'usuario_nombre']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
