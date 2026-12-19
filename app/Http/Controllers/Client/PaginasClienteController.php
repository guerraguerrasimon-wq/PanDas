<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\CustomerPaymentMethod;
use App\Models\Mesa;
use App\Models\Reservacion;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PaginasClienteController extends Controller
{
    public function dashboard(PaymentGatewayManager $gateways)
    {
        $products = Schema::hasTable('productos') ? DB::table('productos') : null;
        if ($products) {
            if (Schema::hasColumn('productos', 'activo')) $products->where('activo', 1);
            if (Schema::hasColumn('productos', 'disponible')) $products->where('disponible', 1);
            if (Schema::hasColumn('productos', 'stock_actual')) $products->where('stock_actual', '>', 0);
            $destacados = $products->orderByDesc(Schema::hasColumn('productos', 'creado_en') ? 'creado_en' : 'id')->limit(4)->get();
            $this->attachCategoriesAndImage($destacados);
        } else {
            $destacados = collect();
        }

        $cartTable = $this->firstTable(['carritos', 'carrito_items']);
        $cartCount = $cartTable ? (int) DB::table($cartTable)->where('usuario_id', auth()->id())->sum('cantidad') : 0;
        $favoriteIds = Schema::hasTable('favoritos')
            ? DB::table('favoritos')->where('usuario_id', auth()->id())->pluck('producto_id')->all() : [];
        $proximaReserva = Schema::hasTable('reservaciones') && Schema::hasTable('mesas')
            ? Reservacion::query()
                ->with('mesa')
                ->where('usuario_id', auth()->id())
                ->whereIn('estado', [Reservacion::STATE_PENDING, Reservacion::STATE_CONFIRMED])
                ->orderBy('fecha')
                ->orderBy('hora')
                ->get()
                ->first(fn (Reservacion $reservation) => $reservation->startsAt()->isFuture())
            : null;

        return view('client.pages.DashboardCliente', [
            'direccion' => null, 'cartCount' => $cartCount, 'cupon' => null,
            'proximaReserva' => $proximaReserva, 'destacados' => $destacados,
            'favoriteIds' => $favoriteIds,
            'tarjetas' => Schema::hasTable('metodos_pago_cliente')
                ? CustomerPaymentMethod::query()->where('usuario_id', auth()->id())->where('estado', 'ACTIVO')->orderByDesc('principal')->get()
                : collect(),
            'paymentGatewayConfigured' => $gateways->isConfigured(),
        ]);
    }

    public function cart()
    {
        $table = $this->firstTable(['carritos', 'carrito_items']);
        $items = collect();
        if ($table && Schema::hasTable('productos')) {
            $items = DB::table($table)->where($table.'.usuario_id', auth()->id())
                ->join('productos', 'productos.id', '=', $table.'.producto_id')
                ->select($table.'.id as cart_id', $table.'.cantidad as cart_cantidad', 'productos.*')->get()
                ->map(function ($row) {
                    $item = (object) ['id' => $row->cart_id, 'cantidad' => $row->cart_cantidad];
                    $row->imagen_url = $this->resolveImagenUrl($row->imagen_url ?? ($row->imagen ?? null));
                    $item->product = $row;
                    return $item;
                });
        }

        $total = $items->sum(fn ($item) => $item->cantidad * $item->product->precio_venta);
        $direcciones = Schema::hasTable('direcciones_cliente')
            ? CustomerAddress::query()->where('usuario_id', auth()->id())->orderByDesc('principal')->get()
            : collect();
        $checkoutKey = session('checkout_idempotency_key');
        if (! is_string($checkoutKey) || ! Str::isUuid($checkoutKey)) {
            $checkoutKey = (string) Str::uuid();
            session()->put('checkout_idempotency_key', $checkoutKey);
        }

        return view('client.pages.CarritoCliente', compact('items', 'direcciones', 'total', 'checkoutKey'));
    }

    public function favorites()
    {
        $favorites = collect();
        if (Schema::hasTable('favoritos') && Schema::hasTable('productos')) {
            $favorites = DB::table('favoritos')->where('favoritos.usuario_id', auth()->id())
                ->join('productos', 'productos.id', '=', 'favoritos.producto_id')
                ->select('favoritos.id as favorite_id', 'favoritos.producto_id', 'productos.*')
                ->get()->map(function ($row) {
                    $row->imagen_url = $this->resolveImagenUrl($row->imagen_url ?? ($row->imagen ?? null));
                    return (object) ['id' => $row->favorite_id, 'product' => $row];
                });
        }

        $sugeridos = $this->availableProducts(4);
        return view('client.pages.FavoritosCliente', compact('favorites', 'sugeridos'));
    }

    public function orders()
    {
        $orders = collect();
        if (Schema::hasTable('pedidos')) {
            $orders = DB::table('pedidos')->where('usuario_id', auth()->id())->orderByDesc('id')->get();
            $payments = Schema::hasTable('pagos_pedido')
                ? DB::table('pagos_pedido')->whereIn('pedido_id', $orders->pluck('id'))->orderByDesc('id')->get()->groupBy('pedido_id')
                : collect();
            $orders = $orders->map(function ($order) use ($payments) {
                $orderDate = $order->creado_en ?? $order->created_at ?? null;
                $order->creado_en = $orderDate ? Carbon::parse($orderDate) : null;
                $order->pago = $payments->get($order->id)?->first();
                $order->items = Schema::hasTable('detalle_pedidos')
                    ? DB::table('detalle_pedidos')->where('pedido_id', $order->id)->get()->map(function ($item) {
                        $item->product = Schema::hasTable('productos') ? DB::table('productos')->where('id', $item->producto_id)->first() : null;
                        return $item;
                    }) : collect();
                return $order;
            });
        }

        return view('client.pages.PedidosCliente', [
            'enProceso' => $orders->whereIn('estado', ['PENDIENTE', 'PREPARANDO', 'EN_CAMINO'])->values(),
            'entregados' => $orders->where('estado', 'ENTREGADO')->values(),
            'noEntregados' => $orders->where('estado', 'CANCELADO')->values(),
        ]);
    }

    public function reservations()
    {
        $proximas = collect();
        $anteriores = collect();
        $reservationsEnabled = Schema::hasTable('reservaciones') && Schema::hasTable('mesas');
        $reservationTablesAvailable = $reservationsEnabled && Mesa::query()->where('activa', true)->exists();
        if ($reservationsEnabled) {
            $all = Reservacion::query()
                ->with('mesa')
                ->where('usuario_id', auth()->id())
                ->orderBy('fecha')
                ->orderBy('hora')
                ->get();
            $proximas = $all->filter(
                fn (Reservacion $reservation) => $reservation->startsAt()->isFuture()
                    && in_array($reservation->estado, [Reservacion::STATE_PENDING, Reservacion::STATE_CONFIRMED], true)
            )->values();
            $anteriores = $all->reject(fn (Reservacion $reservation) => $proximas->contains('id', $reservation->id))->values();
        }

        return view('client.pages.ReservacionesCliente', compact(
            'proximas',
            'anteriores',
            'reservationsEnabled',
            'reservationTablesAvailable',
        ));
    }

    public function offers()
    {
        $activos = collect();
        $proximos = collect();
        if (Schema::hasTable('cupones')) {
            $coupons = DB::table('cupones')->where('activo', 1)->get()->map(function ($coupon) {
                $coupon->vigente_desde = Carbon::parse($coupon->vigente_desde);
                $coupon->vigente_hasta = Carbon::parse($coupon->vigente_hasta);
                return $coupon;
            });
            $activos = $coupons->filter(fn ($coupon) => $coupon->vigente_desde->lte(now()) && $coupon->vigente_hasta->gte(now()))->values();
            $proximos = $coupons->filter(fn ($coupon) => $coupon->vigente_desde->gt(now()))->values();
        }

        return view('client.pages.OfertasCliente', compact('activos', 'proximos'));
    }

    private function availableProducts(int $limit)
    {
        if (! Schema::hasTable('productos')) return collect();
        $query = DB::table('productos');
        if (Schema::hasColumn('productos', 'activo')) $query->where('activo', 1);
        if (Schema::hasColumn('productos', 'disponible')) $query->where('disponible', 1);
        if (Schema::hasColumn('productos', 'stock_actual')) $query->where('stock_actual', '>', 0);
        $products = $query->orderBy('nombre')->limit($limit)->get();
        $this->attachCategoriesAndImage($products);
        return $products;
    }

    private function attachCategoriesAndImage($products): void
    {
        foreach ($products as $product) {
            $product->imagen_url = $this->resolveImagenUrl($product->imagen_url ?? ($product->imagen ?? null));
            $product->categoria = isset($product->categoria_id) && Schema::hasTable('categorias')
                ? DB::table('categorias')->where('id', $product->categoria_id)->first() : null;
        }
    }

    private function resolveImagenUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : asset($path);
    }

    private function firstTable(array $tables): ?string
    {
        foreach ($tables as $table) if (Schema::hasTable($table)) return $table;
        return null;
    }
}
