<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderCheckoutService
{
    public function placeOrder(
        User $user,
        string $idempotencyKey,
        string $paymentMethod,
        ?int $addressId,
        ?string $typedAddress
    ): int {
        if ($paymentMethod !== 'cash_on_delivery') {
            throw ValidationException::withMessages(['metodo_pago' => 'Ese método de pago no está configurado.']);
        }

        return DB::transaction(function () use ($user, $idempotencyKey, $addressId, $typedAddress) {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            $existingOrder = DB::table('pagos_pedido')
                ->join('pedidos', 'pedidos.id', '=', 'pagos_pedido.pedido_id')
                ->where('pagos_pedido.clave_idempotencia', $idempotencyKey)
                ->where('pedidos.usuario_id', $user->id)
                ->value('pedidos.id');

            if ($existingOrder) {
                return (int) $existingOrder;
            }

            if (DB::table('pagos_pedido')->where('clave_idempotencia', $idempotencyKey)->exists()) {
                throw ValidationException::withMessages(['checkout' => 'La clave de compra ya fue utilizada.']);
            }

            $address = $this->resolveAddress($user, $addressId, $typedAddress);
            $cartItems = Carrito::query()
                ->where('usuario_id', $user->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['carrito' => 'El carrito está vacío.']);
            }

            $products = Product::query()
                ->whereIn('id', $cartItems->pluck('producto_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $totalCents = 0;
            $lines = [];

            foreach ($cartItems as $item) {
                $product = $products->get($item->producto_id);
                $quantity = (int) $item->cantidad;

                if (! $product || ! $product->activo || ! $product->disponible) {
                    throw ValidationException::withMessages(['carrito' => 'Un producto del carrito ya no está disponible.']);
                }

                if ($quantity < 1 || $quantity > (int) floor((float) $product->stock_actual)) {
                    throw ValidationException::withMessages(['carrito' => "Inventario insuficiente para {$product->nombre}."]);
                }

                $unitPriceCents = $this->toCents((string) $product->precio_venta);
                if ($unitPriceCents < 1) {
                    throw ValidationException::withMessages(['carrito' => "El precio de {$product->nombre} no es válido."]);
                }
                $totalCents += $unitPriceCents * $quantity;
                $lines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $this->toDecimal($unitPriceCents),
                ];
            }

            if ($totalCents <= 0) {
                throw ValidationException::withMessages(['carrito' => 'El total del pedido debe ser mayor que cero.']);
            }

            $orderId = DB::table('pedidos')->insertGetId([
                'usuario_id' => $user->id,
                'estado' => 'PENDIENTE',
                'direccion_entrega' => $address,
                'total' => $this->toDecimal($totalCents),
            ]);

            foreach ($lines as $line) {
                DB::table('detalle_pedidos')->insert([
                    'pedido_id' => $orderId,
                    'producto_id' => $line['product']->id,
                    'cantidad' => $line['quantity'],
                    'precio_unitario' => $line['unit_price'],
                ]);

                DB::table('movimientos_inventario')->insert([
                    'producto_id' => $line['product']->id,
                    'tipo' => 'SALIDA',
                    'motivo' => 'VENTA',
                    'cantidad' => $line['quantity'],
                    'usuario_id' => $user->id,
                    'observaciones' => 'Pedido web #'.$orderId,
                ]);
            }

            DB::table('pagos_pedido')->insert([
                'pedido_id' => $orderId,
                'clave_idempotencia' => $idempotencyKey,
                'metodo' => 'cash_on_delivery',
                'estado' => 'PENDIENTE',
                'monto' => $this->toDecimal($totalCents),
                'moneda' => config('payments.currency', 'COP'),
            ]);

            Carrito::query()->where('usuario_id', $user->id)->delete();

            return (int) $orderId;
        }, 3);
    }

    private function resolveAddress(User $user, ?int $addressId, ?string $typedAddress): string
    {
        if ($addressId !== null) {
            $saved = CustomerAddress::query()
                ->where('usuario_id', $user->id)
                ->whereKey($addressId)
                ->first();

            if (! $saved) {
                throw ValidationException::withMessages(['direccion_id' => 'Selecciona una dirección de tu cuenta.']);
            }

            $address = trim($saved->direccion.', '.$saved->ciudad.($saved->referencia ? ' · '.$saved->referencia : ''));
        } else {
            $address = trim((string) $typedAddress);
        }

        if ($address === '' || mb_strlen($address) > 255) {
            throw ValidationException::withMessages(['direccion_texto' => 'La dirección de entrega no es válida.']);
        }

        return $address;
    }

    private function toCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');
        $fraction = str_pad($fraction, 2, '0');
        return ((int) $whole * 100) + (int) substr($fraction, 0, 2);
    }

    private function toDecimal(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
