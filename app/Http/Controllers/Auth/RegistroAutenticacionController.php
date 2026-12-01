<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistroAutenticacionController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.RegistroAutenticacion');
    }

    public function register(Request $request)
    {
        $request->merge([
            'first' => preg_replace('/\s+/u', ' ', trim((string) $request->input('first', ''))),
            'last' => preg_replace('/\s+/u', ' ', trim((string) $request->input('last', ''))),
            'phone' => preg_replace('/\D+/', '', (string) $request->input('phone', '')),
        ]);

        $data = $request->validate([
            'first'    => ['required', 'string', 'max:80', 'regex:/^[\pL]+(?: [\pL]+)*$/u'],
            'last'     => ['required', 'string', 'max:80', 'regex:/^[\pL]+(?: [\pL]+)*$/u'],
            'email'    => ['required', 'email', 'max:120', 'unique:usuarios,correo'],
            'phone_country' => ['required', 'in:CO,US'],
            'phone'    => ['required', 'digits:10'],
            'password' => ['required', 'string', 'min:8'],
            'terms'    => ['accepted'],
        ], [
            'first.required'    => 'Ingresa tu nombre.',
            'first.regex'       => 'El nombre solo puede contener letras y espacios.',
            'last.required'     => 'Ingresa tu apellido.',
            'last.regex'        => 'El apellido solo puede contener letras y espacios.',
            'phone_country.required' => 'Selecciona el pais de tu telefono.',
            'phone_country.in'  => 'Selecciona Colombia o Estados Unidos.',
            'phone.required'    => 'Ingresa tu numero de telefono.',
            'phone.digits'      => 'El telefono debe tener exactamente 10 digitos.',
            'email.required'    => 'Ingresa tu correo.',
            'email.email'       => 'Ingresa un correo válido.',
            'email.unique'      => 'Este correo ya está registrado.',
            'password.required' => 'Crea una contraseña.',
            'password.min'      => 'La contraseña debe tener mínimo 8 caracteres.',
            'terms.accepted'    => 'Debes aceptar los términos para continuar.',
        ]);

        // Rol "Cliente" (se crea si no existe)
        $rolId = DB::table('roles')->where('nombre', 'Cliente')->value('id')
            ?? DB::table('roles')->insertGetId([
                'nombre' => 'Cliente',
                'descripcion' => 'Usuario registrado desde la web',
            ]);

        // nombre_usuario es obligatorio y único: lo generamos desde el correo
        $base = Str::slug(Str::before($data['email'], '@'), '');
        $nombreUsuario = $base;
        while (User::where('nombre_usuario', $nombreUsuario)->exists()) {
            $nombreUsuario = $base . random_int(100, 9999);
        }

        $user = User::create([
            'nombre_usuario' => $nombreUsuario,
            'nombres'        => $data['first'],
            'apellidos'      => $data['last'],
            'correo'         => $data['email'],
            'password_hash'  => Hash::make($data['password']),
            'rol_id'         => $rolId,
            'activo'         => 1,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('client.dashboard');
    }
}
