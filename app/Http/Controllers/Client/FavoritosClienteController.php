<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = Favorite::with('product')
            ->where('usuario_id', auth()->id())
            ->latest('creado_en')
            ->get()
            ->filter(fn ($f) => $f->product);

        $sugeridos = Product::available()->latest('creado_en')->take(4)->get();

        return view('client.pages.FavoritosCliente', compact('favorites', 'sugeridos'));
    }

    public function toggle(Product $product)
    {
        $fav = Favorite::where('usuario_id', auth()->id())
            ->where('producto_id', $product->id)
            ->first();

        if ($fav) {
            $fav->delete();
        } else {
            Favorite::create([
                'usuario_id'  => auth()->id(),
                'producto_id' => $product->id,
            ]);
        }

        return back();
    }
}
