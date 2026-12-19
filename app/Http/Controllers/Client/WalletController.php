<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerPaymentMethod;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WalletController extends Controller
{
    public function index(PaymentGatewayManager $gateways)
    {
        $userId = auth()->id();
        $methods = Schema::hasTable('metodos_pago_cliente')
            ? CustomerPaymentMethod::query()
                ->where('usuario_id', $userId)
                ->where('estado', 'ACTIVO')
                ->orderByDesc('principal')
                ->get()
            : collect();

        $payments = Schema::hasTable('pagos_pedido') && Schema::hasTable('pedidos')
            ? DB::table('pagos_pedido')
                ->join('pedidos', 'pedidos.id', '=', 'pagos_pedido.pedido_id')
                ->where('pedidos.usuario_id', $userId)
                ->orderByDesc('pagos_pedido.creado_en')
                ->limit(50)
                ->get([
                    'pagos_pedido.pedido_id',
                    'pagos_pedido.metodo',
                    'pagos_pedido.estado',
                    'pagos_pedido.monto',
                    'pagos_pedido.moneda',
                    'pagos_pedido.referencia_proveedor',
                    'pagos_pedido.creado_en',
                ])
            : collect();

        return view('client.pages.BilleteraCliente', [
            'methods' => $methods,
            'payments' => $payments,
            'paymentGatewayConfigured' => $gateways->isConfigured(),
            'paymentProvider' => $gateways->provider(),
        ]);
    }
}
