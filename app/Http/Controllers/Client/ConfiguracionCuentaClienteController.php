<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\CustomerPaymentMethod;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConfiguracionCuentaClienteController extends Controller
{
    public function index(PaymentGatewayManager $gateways)
    {
        $user = auth()->user();
        $pedidosActivos = Schema::hasTable('pedidos')
            ? DB::table('pedidos')->where('usuario_id', $user->id)->whereIn('estado', ['PENDIENTE', 'PREPARANDO', 'EN_CAMINO'])->count()
            : 0;

        return view('client.pages.CuentaCliente', [
            'user' => $user,
            'pedidosActivos' => $pedidosActivos,
            'direcciones' => Schema::hasTable('direcciones_cliente')
                ? CustomerAddress::query()->where('usuario_id', $user->id)->orderByDesc('principal')->orderBy('id')->get()
                : collect(),
            'tarjetas' => Schema::hasTable('metodos_pago_cliente')
                ? CustomerPaymentMethod::query()->where('usuario_id', $user->id)->where('estado', 'ACTIVO')->orderByDesc('principal')->get()
                : collect(),
            'paymentGatewayConfigured' => $gateways->isConfigured(),
            'paymentProvider' => $gateways->provider(),
            'facturacion' => null,
            'prefs' => (object) [],
        ]);
    }
}
