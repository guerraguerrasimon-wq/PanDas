<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Product;
use App\Models\Reservacion;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaginasAdministradorController extends Controller
{
    public function dashboard()
    {
        $ingresosHoy = Schema::hasTable('ventas')
            ? (float) DB::table('ventas')->whereDate('fecha_hora', today())->where('estado', 'CONFIRMADA')->sum('total') : null;
        $egresosMes = Schema::hasTable('egresos')
            ? (float) DB::table('egresos')->whereMonth('fecha', now()->month)->sum('monto') : null;
        $pedidosPendientes = Schema::hasTable('pedidos')
            ? DB::table('pedidos')->where('estado', 'PENDIENTE')->count() : null;
        $reservasHoy = Schema::hasTable('reservaciones')
            ? DB::table('reservaciones')->whereDate('fecha', today())->count() : null;
        $ultimosPedidos = Schema::hasTable('pedidos')
            ? DB::table('pedidos')->orderByDesc(Schema::hasColumn('pedidos', 'creado_en') ? 'creado_en' : 'id')->limit(5)->get()->map(function ($row) {
                $user = isset($row->usuario_id) ? DB::table('usuarios')->where('id', $row->usuario_id)->first() : null;
                $row->cliente = trim(($user->nombres ?? '').' '.($user->apellidos ?? ''));
                return $row;
            }) : collect();
        $alertas = Schema::hasView('vw_alertas_stock') ? DB::table('vw_alertas_stock')->get() : collect();

        return view('admin.pages.DashboardAdministrador', compact(
            'ingresosHoy', 'egresosMes', 'pedidosPendientes', 'reservasHoy', 'ultimosPedidos', 'alertas'
        ));
    }

    public function productos()
    {
        $productos = Schema::hasTable('productos')
            ? Product::query()->with('categoria')->orderBy('nombre')->paginate(15)->withQueryString()
            : collect();
        $categorias = Schema::hasTable('categorias') ? DB::table('categorias')->orderBy('nombre')->get() : collect();
        $unidades = Schema::hasTable('unidades_medida') ? DB::table('unidades_medida')->orderBy('nombre')->get() : collect();
        $proveedores = Schema::hasTable('proveedores') ? DB::table('proveedores')->orderBy('nombre')->get() : collect();

        return view('admin.pages.ProductosAdministrador', compact('productos', 'categorias', 'unidades', 'proveedores'));
    }

    public function inventario()
    {
        $productos = Schema::hasTable('productos') ? DB::table('productos')->orderBy('nombre')->get() : collect();
        $materias = Schema::hasTable('materias_primas') ? DB::table('materias_primas')->orderBy('nombre')->get() : collect();
        $existencias = Schema::hasView('vw_existencias') ? DB::table('vw_existencias')->get() : collect();

        return view('admin.pages.InventarioAdministrador', compact('productos', 'materias', 'existencias'));
    }

    public function pedidos()
    {
        $pedidos = Schema::hasTable('pedidos') ? DB::table('pedidos')->orderByDesc(Schema::hasColumn('pedidos', 'creado_en') ? 'creado_en' : 'id')->get() : collect();
        $payments = Schema::hasTable('pagos_pedido')
            ? DB::table('pagos_pedido')->whereIn('pedido_id', $pedidos->pluck('id'))->orderByDesc('id')->get()->groupBy('pedido_id')
            : collect();
        foreach ($pedidos as $pedido) {
            $user = isset($pedido->usuario_id) ? DB::table('usuarios')->where('id', $pedido->usuario_id)->first() : null;
            $pedido->cliente = trim(($user->nombres ?? '').' '.($user->apellidos ?? ''));
            $pedido->pago = $payments->get($pedido->id)?->first();
        }
        return view('admin.pages.PedidosAdministrador', compact('pedidos'));
    }

    public function reservaciones()
    {
        $reservationsEnabled = Schema::hasTable('reservaciones') && Schema::hasTable('mesas');
        $reservas = $reservationsEnabled
            ? Reservacion::query()->with(['user', 'mesa'])->orderByDesc('fecha')->orderByDesc('hora')->get()
            : collect();
        $mesas = $reservationsEnabled ? Mesa::query()->orderBy('nombre')->get() : collect();

        return view('admin.pages.ReservacionesAdministrador', compact('reservas', 'mesas', 'reservationsEnabled'));
    }

    public function mesas()
    {
        $reservationsEnabled = Schema::hasTable('mesas') && Schema::hasTable('reservaciones');
        $mesas = $reservationsEnabled ? Mesa::query()->orderBy('nombre')->get() : collect();
        return view('admin.pages.MesasAdministrador', compact('mesas', 'reservationsEnabled'));
    }

    public function cupones()
    {
        $cupones = Schema::hasTable('cupones') ? DB::table('cupones')->orderByDesc('id')->get() : collect();
        foreach ($cupones as $cupon) {
            $cupon->vigente_desde = Carbon::parse($cupon->vigente_desde ?? today());
            $cupon->vigente_hasta = Carbon::parse($cupon->vigente_hasta ?? today());
        }
        return view('admin.pages.CuponesAdministrador', compact('cupones'));
    }

    public function ventas()
    {
        $total30 = Schema::hasTable('ventas') ? (float) DB::table('ventas')->where('fecha_hora', '>=', now()->subDays(30))->where('estado', 'CONFIRMADA')->sum('total') : null;
        $numVentas = Schema::hasTable('ventas') ? DB::table('ventas')->where('fecha_hora', '>=', now()->subDays(30))->where('estado', 'CONFIRMADA')->count() : null;
        $topProductos = Schema::hasView('vw_ventas_diarias_producto') ? DB::table('vw_ventas_diarias_producto')->where('fecha', '>=', today()->subDays(30))->selectRaw('producto, SUM(unidades_vendidas) as unidades, SUM(valor_vendido) as valor')->groupBy('producto')->orderByDesc('unidades')->limit(10)->get() : collect();
        $porMedio = Schema::hasView('vw_ventas_por_medio_pago') ? DB::table('vw_ventas_por_medio_pago')->where('fecha', '>=', today()->subDays(30))->selectRaw('medio_pago, SUM(num_ventas) as ventas, SUM(valor_recibido) as valor')->groupBy('medio_pago')->get() : collect();
        return view('admin.pages.VentasAdministrador', compact('total30', 'numVentas', 'topProductos', 'porMedio'));
    }

    public function egresos()
    {
        $egresos = Schema::hasTable('egresos') ? DB::table('egresos')->orderByDesc('fecha')->get()->map(function ($row) { $row->fecha = Carbon::parse($row->fecha); return $row; }) : collect();
        $gastosMes = Schema::hasTable('egresos') ? (float) DB::table('egresos')->whereMonth('fecha', now()->month)->sum('monto') : null;
        $comprasMes = Schema::hasTable('compras') ? (float) DB::table('compras')->whereMonth('fecha_compra', now()->month)->whereYear('fecha_compra', now()->year)->sum('total') : null;
        return view('admin.pages.EgresosAdministrador', compact('egresos', 'gastosMes', 'comprasMes'));
    }
}
