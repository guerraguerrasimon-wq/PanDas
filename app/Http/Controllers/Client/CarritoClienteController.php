<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Product;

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
        $item = Carrito::firstOrNew([
            'usuario_id'  => auth()->id(),
            'producto_id' => $product->id,
        ]);

        $max = max(1, (int) floor($product->stock_actual));
        $item->cantidad = min(($item->exists ? $item->cantidad : 0) + 1, $max);
        $item->save();

        return back()->with('ok', $product->nombre . ' se agregó al carrito.');
    }

    public function remove(Carrito $cart)
    {
        abort_unless($cart->usuario_id === auth()->id(), 403);
        $cart->delete();

        return back()->with('ok', 'Producto quitado del carrito.');
    }
}
