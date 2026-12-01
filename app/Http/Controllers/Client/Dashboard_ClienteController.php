<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $featuredProducts = Product::available()
            ->latest('creado_en')
            ->take(8)
            ->get();

        $recentAddress = Order::where('usuario_id', $user->id)
            ->whereNotNull('direccion_entrega')
            ->latest('creado_en')
            ->value('direccion_entrega');

        $cartCount = (int) Carrito::where('usuario_id', $user->id)->sum('cantidad');
        $favoriteIds = Favorite::where('usuario_id', $user->id)->pluck('producto_id')->all();

        return view('client.pages.DashboardCliente', [
            'direccion' => $recentAddress,
            'cartCount' => $cartCount,
            'cupon' => null,
            'proximaReserva' => null,
            'destacados' => $featuredProducts,
            'favoriteIds' => $favoriteIds,
            'tarjetas' => collect(),
        ]);
    }
}
