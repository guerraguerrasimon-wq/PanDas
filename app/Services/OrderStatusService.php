<?php

namespace App\Services;

use App\Models\OrderPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    private const TRANSITIONS = [
        'PENDIENTE' => ['PENDIENTE', 'PREPARANDO', 'CANCELADO'],
        'PREPARANDO' => ['PREPARANDO', 'EN_CAMINO', 'CANCELADO'],
        'EN_CAMINO' => ['EN_CAMINO', 'ENTREGADO'],
        'ENTREGADO' => ['ENTREGADO'],
        'CANCELADO' => ['CANCELADO'],
    ];

    public function update(int $orderId, string $nextState, int $adminId): void
    {
        DB::transaction(function () use ($orderId, $nextState, $adminId) {
            $order = DB::table('pedidos')->where('id', $orderId)->lockForUpdate()->first();
            if (! $order) {
                abort(404);
            }

            if (! in_array($nextState, self::TRANSITIONS[$order->estado] ?? [], true)) {
                throw ValidationException::withMessages(['estado' => 'No se permite esa transición de pedido.']);
            }

            if ($nextState === $order->estado) {
                return;
            }

            if ($nextState === 'CANCELADO') {
                $payment = OrderPayment::query()
                    ->where('pedido_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if ($payment && ! in_array($payment->estado, ['PENDIENTE', 'RECHAZADO', 'CANCELADO'], true)) {
                    throw ValidationException::withMessages([
                        'estado' => 'El pago está en curso o aprobado; debe resolverse antes de cancelar el pedido.',
                    ]);
                }

                foreach (DB::table('detalle_pedidos')->where('pedido_id', $orderId)->orderBy('id')->get() as $line) {
                    DB::table('movimientos_inventario')->insert([
                        'producto_id' => $line->producto_id,
                        'tipo' => 'ENTRADA',
                        'motivo' => 'OTRO',
                        'cantidad' => $line->cantidad,
                        'usuario_id' => $adminId,
                        'observaciones' => 'Reversión de pedido #'.$orderId,
                    ]);
                }

                if ($payment && $payment->estado !== 'CANCELADO') {
                    $payment->update(['estado' => 'CANCELADO']);
                }
            }

            DB::table('pedidos')->where('id', $orderId)->update([
                'estado' => $nextState,
                'actualizado_en' => now(),
            ]);
        }, 3);
    }
}
