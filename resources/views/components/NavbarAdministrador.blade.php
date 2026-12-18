@php
$pg = trim($__env->yieldContent('page'));
$items = [
    ['dashboard',     'Resumen',        'chart', route('admin.dashboard')],
    ['productos',     'Productos',      'bread', route('admin.productos.index')],
    ['inventario',    'Inventario',     'box',   route('admin.inventario.index')],
    ['pedidos',       'Pedidos',        'bag',   route('admin.pedidos.index')],
    ['reservaciones', 'Reservaciones',  'calendar', route('admin.reservaciones.index')],
    ['mesas',         'Mesas',          'table', route('admin.mesas.index')],
    ['cupones',       'Cupones',        'ticket', route('admin.cupones.index')],
    ['ventas',        'Ventas',         'cash',  route('admin.ventas.index')],
    ['egresos',       'Egresos',        'receipt', route('admin.egresos.index')],
];
@endphp
<aside class="side" aria-label="Menú de administración">
<div class="brand">DAS <small>ADMINISTRACIÓN</small></div>
@foreach($items as [$key, $label, $icon, $url])
    <a class="s-i {{ $pg === $key ? 'on' : '' }}" href="{{ $url }}" @if($pg === $key) aria-current="page" @endif>@include('components.Icono', ['n' => $icon]){{ $label }}</a>
@endforeach
<div class="spacer"></div>
<div class="who">{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</div>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-block" style="background:rgba(255,255,255,.09)" type="submit">@include('components.Icono', ['n' => 'logout']) Cerrar sesión</button>
</form>
</aside>
