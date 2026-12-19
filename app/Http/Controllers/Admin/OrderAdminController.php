<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function updateStatus(Request $request, int $order, OrderStatusService $orders): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:PENDIENTE,PREPARANDO,EN_CAMINO,ENTREGADO,CANCELADO'],
        ]);

        $orders->update($order, $validated['estado'], (int) $request->user()->id);

        return back()->with('ok', 'El estado del pedido fue actualizado.');
    }
}
