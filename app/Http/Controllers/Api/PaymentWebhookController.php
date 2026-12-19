<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrderPayment;
use App\Services\Payments\PaymentGatewayManager;
use App\ValueObjects\Payments\PaymentStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function receive(Request $request, string $provider, PaymentGatewayManager $gateways): JsonResponse
    {
        if (! $gateways->isConfigured()) {
            return response()->json(['message' => 'Payment provider is not configured.'], 503);
        }

        if (! hash_equals($gateways->provider(), $provider)) {
            return response()->json(['message' => 'Unknown payment provider.'], 404);
        }

        $event = $gateways->gateway()->verifyWebhook($request);
        if (
            $event->eventId === null
            || trim($event->eventId) === ''
            || trim($event->providerReference) === ''
        ) {
            return response()->json(['message' => 'The verified event is incomplete.'], 422);
        }
        $eventKey = hash('sha256', $provider."\0".$event->eventId);

        DB::transaction(function () use ($event, $eventKey, $provider) {
            $payment = OrderPayment::query()
                ->where('proveedor', $provider)
                ->where('referencia_proveedor', $event->providerReference)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                abort(404, 'Payment reference not found.');
            }

            $amountMinor = $this->toMinorUnits((string) $payment->monto);
            if (
                $event->amountMinor !== $amountMinor
                || ! hash_equals(strtoupper($payment->moneda), strtoupper($event->currency))
                || ($event->idempotencyKey !== null && ! hash_equals($payment->clave_idempotencia, $event->idempotencyKey))
            ) {
                abort(422, 'Verified payment data does not match the order.');
            }

            $processedEvent = DB::table('eventos_pago_proveedor')
                ->where('clave_evento', $eventKey)
                ->first();

            if ($processedEvent) {
                if ((int) $processedEvent->pago_pedido_id !== (int) $payment->id) {
                    abort(409, 'Payment event is already linked to another payment.');
                }

                return;
            }

            $nextState = $this->databaseState($event->status);
            $allowedTransitions = [
                'PENDIENTE' => ['PENDIENTE', 'PROCESANDO', 'APROBADO', 'RECHAZADO', 'CANCELADO'],
                'PROCESANDO' => ['PROCESANDO', 'APROBADO', 'RECHAZADO', 'CANCELADO'],
                'APROBADO' => ['APROBADO', 'REEMBOLSADO'],
                'RECHAZADO' => ['RECHAZADO'],
                'CANCELADO' => ['CANCELADO'],
                'REEMBOLSADO' => ['REEMBOLSADO'],
            ];

            if (! in_array($nextState, $allowedTransitions[$payment->estado] ?? [], true)) {
                abort(409, 'Invalid payment state transition.');
            }

            DB::table('eventos_pago_proveedor')->insert([
                'pago_pedido_id' => $payment->id,
                'clave_evento' => $eventKey,
            ]);

            $payment->update([
                'estado' => $nextState,
                'evento_proveedor_id' => $eventKey,
            ]);
        }, 3);

        return response()->json(['received' => true]);
    }

    private function databaseState(PaymentStatus $status): string
    {
        return match ($status) {
            PaymentStatus::Pending => 'PENDIENTE',
            PaymentStatus::Processing => 'PROCESANDO',
            PaymentStatus::Approved => 'APROBADO',
            PaymentStatus::Rejected => 'RECHAZADO',
            PaymentStatus::Cancelled => 'CANCELADO',
            PaymentStatus::Refunded => 'REEMBOLSADO',
        };
    }

    private function toMinorUnits(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');
        return ((int) $whole * 100) + (int) substr(str_pad($fraction, 2, '0'), 0, 2);
    }
}
