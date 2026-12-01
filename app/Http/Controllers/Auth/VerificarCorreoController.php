<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show()
    {
        return view('auth.VerificacionCorreo', ['correo' => auth()->user()?->correo]);
    }

    public function confirmation()
    {
        return view('auth.ConfirmacionCorreo');
    }
}
