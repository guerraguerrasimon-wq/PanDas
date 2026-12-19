<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index()
    {
        $items = Carrito::with('product')
            ->where('usuario_id', auth()->id())
            ->get()
            ->filter(fn ($i) => $i->product);

        $total = $items->sum(fn ($i) => $i->cantidad * $i->product->precio_venta);

        return view('client.pages.CarritoCliente', [
            'items' => $items,
            'direcciones' => collect(),
            'total' => $total,
        ]);
    }

    public function add(Product $product)
    {
        DB::transaction(function () use ($product) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $lockedProduct = Product::query()->whereKey($product->id)->lockForUpdate()->firstOrFail();
            if (! $lockedProduct->activo || ! $lockedProduct->disponible || $lockedProduct->stock_actual < 1) {
                throw ValidationException::withMessages(['carrito' => 'Este producto no está disponible.']);
            }

            $item = Carrito::query()->firstOrNew([
                'usuario_id' => auth()->id(),
                'producto_id' => $lockedProduct->id,
            ]);
            $max = (int) floor((float) $lockedProduct->stock_actual);
            if ($item->cantidad >= $max) {
                throw ValidationException::withMessages(['carrito' => 'No hay más unidades disponibles para agregar.']);
            }

            $item->cantidad = ($item->exists ? $item->cantidad : 0) + 1;
            $item->save();
        }, 3);

        return back()->with('ok', $product->nombre . ' se agregó al carrito.');
    }

    public function update(Request $request, Carrito $cart): RedirectResponse
    {
        $validated = $request->validate(['cantidad' => ['required', 'integer', 'min:1']]);

        DB::transaction(function () use ($cart, $validated) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $item = Carrito::query()->whereKey($cart->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $item->usuario_id === (int) auth()->id(), 404);
            $product = Product::query()->whereKey($item->producto_id)->lockForUpdate()->firstOrFail();
            $available = (int) floor((float) $product->stock_actual);

            if (! $product->activo || ! $product->disponible || $validated['cantidad'] > $available) {
                throw ValidationException::withMessages(['cantidad' => 'La cantidad supera el inventario disponible.']);
            }

            $item->update(['cantidad' => (int) $validated['cantidad']]);
        }, 3);

        return back()->with('ok', 'La cantidad del carrito fue actualizada.');
    }

    public function remove(Carrito $cart): RedirectResponse
    {
        DB::transaction(function () use ($cart) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $item = Carrito::query()->whereKey($cart->id)->lockForUpdate()->firstOrFail();
            abort_unless((int) $item->usuario_id === (int) auth()->id(), 404);
            $item->delete();
        }, 3);

        return back()->with('ok', 'Producto quitado del carrito.');
    }

    public function checkout(Request $request, OrderCheckoutService $checkout): RedirectResponse
    {
        if (
            ! Schema::hasTable('direcciones_cliente')
            || ! Schema::hasTable('pagos_pedido')
            || ! Schema::hasTable('movimientos_inventario')
            || ! Schema::hasTable('detalle_pedidos')
            || ! Schema::hasTable('pedidos')
            || ! Schema::hasTable('productos')
            || ! Schema::hasTable('carrito_items')
        ) {
            return back()->withErrors(['checkout' => 'El esquema de pedidos aún no está reconciliado.']);
        }

        $validated = $request->validate([
            'checkout_key' => ['required', 'uuid'],
            'metodo_pago' => ['required', 'in:cash_on_delivery'],
            'direccion_id' => ['nullable', 'integer', 'required_without:direccion_texto'],
            'direccion_texto' => ['nullable', 'string', 'max:255', 'required_without:direccion_id'],
        ]);

        if (! hash_equals((string) $request->session()->get('checkout_idempotency_key'), $validated['checkout_key'])) {
            return back()->withErrors(['checkout' => 'El formulario expiró. Recarga el carrito e inténtalo de nuevo.']);
        }

        $orderId = $checkout->placeOrder(
            $request->user(),
            $validated['checkout_key'],
            $validated['metodo_pago'],
            isset($validated['direccion_id']) ? (int) $validated['direccion_id'] : null,
            $validated['direccion_texto'] ?? null,
        );

        $request->session()->put('checkout_idempotency_key', (string) Str::uuid());

        return redirect()->route('orders.index')
            ->with('ok', "Pedido #{$orderId} creado. El pago quedó pendiente para el momento de la entrega.");
    }
}
