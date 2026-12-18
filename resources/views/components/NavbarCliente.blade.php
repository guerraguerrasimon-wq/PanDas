@php
$pg = trim($__env->yieldContent('page'));
$desktopItems = [
    ['home', 'Inicio', 'home', route('client.dashboard')],
    ['catalog', 'Catálogo', 'grid', route('panel.catalog')],
    ['orders', 'Pedidos', 'bag', route('orders.index')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers', 'Ofertas', 'ticket', route('offers.index')],
    ['favorites', 'Favoritos', 'heart', route('favorites.index')],
    ['account', 'Cuenta', 'user', route('account.show')],
];
$items = [
    ['home',         'Inicio',        'home',     route('client.dashboard')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers',       'Ofertas',       'ticket',   route('offers.index')],
    ['favorites',    'Favoritos',     'heart',    route('favorites.index')],
    ['account',      'Cuenta',        'user',     route('account.show')],
];
@endphp
<header class="app-header">
  <div class="wrap">
    <a class="app-logo" href="{{ route('client.dashboard') }}" aria-label="DAS Panadería, inicio cliente">DAS<small>PANADERÍA</small></a>
    <nav class="app-nav" aria-label="Navegación del cliente">
      @foreach($desktopItems as [$key, $label, $icon, $url])
        <a class="{{ $pg === $key ? 'on' : '' }}" href="{{ $url }}" @if($pg === $key) aria-current="page" @endif>
          @include('components.Icono', ['n' => $icon])<span>{{ $label }}</span>
        </a>
      @endforeach
    </nav>
  </div>
</header>
<nav class="float-nav" aria-label="Navegación principal">
@foreach($items as [$key, $label, $icon, $url])
    <a class="nav-i {{ $pg === $key ? 'on' : '' }}" href="{{ $url }}" aria-label="{{ $label }}" @if($pg === $key) aria-current="page" @endif>
    @include('components.Icono', ['n' => $icon])<span>{{ $label }}</span>
    </a>
@endforeach
</nav>
