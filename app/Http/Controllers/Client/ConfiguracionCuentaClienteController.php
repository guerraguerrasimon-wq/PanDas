<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConfiguracionCuentaClienteController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $pedidosActivos = Schema::hasTable('pedidos')
            ? DB::table('pedidos')->where('usuario_id', $user->id)->whereIn('estado', ['PENDIENTE', 'PREPARANDO', 'EN_CAMINO'])->count()
            : 0;

        return view('client.pages.CuentaCliente', [
            'user' => $user,
            'pedidosActivos' => $pedidosActivos,
            'direcciones' => collect(),
            'tarjetas' => collect(),
            'facturacion' => null,
            'prefs' => (object) [],
        ]);
    }
}
