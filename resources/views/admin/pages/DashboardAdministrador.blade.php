@extends('layouts.LayoutAdministrador')

@section('title', 'Resumen')
@section('subtitle', 'Cómo va el día en DAS.')
@section('page', 'dashboard')

@section('content')
  <div class="stats stats-4">
    <div class="stat"><span>Ingresos de hoy</span><strong>{{ $ingresosHoy === null ? 'No disponible' : '$'.number_format($ingresosHoy, 0, ',', '.') }}</strong></div>
    <div class="stat"><span>Egresos del mes</span><strong>{{ $egresosMes === null ? 'No disponible' : '$'.number_format($egresosMes, 0, ',', '.') }}</strong></div>
    <div class="stat"><span>Pedidos por atender</span><strong>{{ $pedidosPendientes === null ? 'No disponible' : $pedidosPendientes }}</strong></div>
    <div class="stat"><span>Reservas de hoy</span><strong>{{ $reservasHoy === null ? 'No disponible' : $reservasHoy }}</strong></div>
  </div>

  <div class="cols">
    <section>
      <div class="section-head"><h2 style="font-size:22px">Últimos pedidos</h2><a href="{{ route('admin.pedidos.index') }}">Ver todos</a></div>
      @include('admin.components.TablaAdmin', [
        'columnas' => ['#', 'Cliente', 'Estado', 'Total'],
        'filas' => $ultimosPedidos->map(fn ($o) => ['#'.$o->id, e($o->cliente), '<span class="tag">'.e($o->estado).'</span>', '$'.number_format($o->total, 0, ',', '.')])->all(),
        'vacio' => 'Todavía no hay pedidos.'])
    </section>
    <section>
      <div class="section-head"><h2 style="font-size:22px">Stock bajo</h2><a href="{{ route('admin.inventario.index') }}">Inventario</a></div>
      @include('admin.components.TablaAdmin', [
        'columnas' => ['Ítem', 'Actual', 'Mínimo'],
        'filas' => $alertas->map(fn ($a) => [e($a->nombre), '<span class="tag warn">'.rtrim(rtrim(number_format($a->stock_actual, 3, '.', ''), '0'), '.').' '.e($a->unidad).'</span>', rtrim(rtrim(number_format($a->stock_minimo, 3, '.', ''), '0'), '.')])->all(),
        'vacio' => 'Todo el inventario está en orden.'])
    </section>
  </div>
@endsection
