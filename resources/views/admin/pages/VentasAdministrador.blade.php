@extends('layouts.LayoutAdministrador')

@section('title', 'Ventas')
@section('subtitle', 'Ventas confirmadas del punto de venta en los últimos 30 días.')
@section('page', 'ventas')

@section('content')
  <div class="stats" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat"><span>Vendido (30 días)</span><strong>{{ $total30 === null ? 'No disponible' : '$'.number_format($total30, 0, ',', '.') }}</strong></div>
    <div class="stat"><span>Ventas confirmadas</span><strong>{{ $numVentas === null ? 'No disponible' : $numVentas }}</strong></div>
    <div class="stat"><span>Ticket promedio</span><strong>{{ $numVentas === null ? 'No disponible' : '$'.number_format($numVentas ? $total30 / $numVentas : 0, 0, ',', '.') }}</strong></div>
  </div>

  <div class="cols">
    <section>
      <div class="section-head"><h2 style="font-size:22px">Más vendidos</h2></div>
      @include('admin.components.TablaAdmin', ['columnas' => ['Producto', 'Unidades', 'Valor'],
        'filas' => $topProductos->map(fn ($p) => [e($p->producto), rtrim(rtrim(number_format($p->unidades, 3, '.', ''), '0'), '.'), '$'.number_format($p->valor, 0, ',', '.')])->all(),
        'vacio' => 'Aún no hay ventas registradas.'])
    </section>
    <section>
      <div class="section-head"><h2 style="font-size:22px">Por medio de pago</h2></div>
      @include('admin.components.TablaAdmin', ['columnas' => ['Medio', 'Ventas', 'Valor'],
        'filas' => $porMedio->map(fn ($m) => [e($m->medio_pago), $m->ventas, '$'.number_format($m->valor, 0, ',', '.')])->all(),
        'vacio' => 'Sin pagos registrados.'])
    </section>
  </div>
@endsection
