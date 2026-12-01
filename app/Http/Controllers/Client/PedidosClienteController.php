<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('details.product')
            ->where('usuario_id', Auth::id())
            ->latest()
            ->get();

        return view('client.pages.PedidosCliente', [
            'enProceso' => $orders->whereIn('estado', ['PENDIENTE', 'PREPARANDO', 'EN_CAMINO'])->values(),
            'entregados' => $orders->where('estado', 'ENTREGADO')->values(),
            'noEntregados' => $orders->where('estado', 'CANCELADO')->values(),
        ]);
    }

    public function show(Order $order)
    {
        return redirect()->route('orders.index');
    }
}
