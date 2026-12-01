@php
$pg = trim($__env->yieldContent('page'));
$items = [
    ['home',         'Inicio',        'home',     route('home')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers',       'Ofertas',       'ticket',   route('offers.index')],
    ['favorites',    'Favoritos',     'heart',    route('favorites.index')],
    ['account',      'Cuenta',        'user',     route('account.show')],
];
@endphp
<nav class="float-nav" aria-label="Navegación principal">
@foreach($items as [$key, $label, $icon, $url])
    <a class="nav-i {{ $pg === $key ? 'on' : '' }}" href="{{ $url }}" aria-label="{{ $label }}" @if($pg === $key) aria-current="page" @endif>
    @include('components.Icono', ['n' => $icon])<span>{{ $label }}</span>
    </a>
@endforeach
</nav>
