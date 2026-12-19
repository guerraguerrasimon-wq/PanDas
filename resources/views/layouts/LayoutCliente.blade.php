<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#f5f4ee">
  <title>@yield('title', 'DAS Panadería')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/client/_DashboardCliente.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components/Tarjetas.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components/_Modales.css') }}">
  @php($clientPage = trim($__env->yieldContent('page')))
  @php($clientStyles = [
    'catalog' => '_CatalogoCliente.css',
    'cart' => '_CarritoCliente.css',
    'favorites' => '_FavoritosCliente.css',
    'offers' => '_OfertasCliente.css',
    'account' => '_CuentaCliente.css',
    'wallet' => '_CuentaCliente.css',
    'orders' => '_PedidosCliente.css',
    'reservations' => '_ReservacionesCliente.css',
  ])
  @if(isset($clientStyles[$clientPage]))
    <link rel="stylesheet" href="{{ asset('assets/css/client/'.$clientStyles[$clientPage]) }}">
  @endif
  @stack('styles')
</head>
<body class="app" data-area="client" data-page="@yield('page')">
  @include('components.Notificacion')

  @include('components.NavbarCliente')

  <main class="wrap page">
    @yield('content')
  </main>

  @if($clientPage === 'reservations' && ($reservationsEnabled ?? false))
    @include('components.ModalReservacion')
  @endif

  @php($clientScripts = [
    'account' => '_CuentaCliente.js',
    'cart' => '_CarritoCliente.js',
    'favorites' => '_FavoritosCliente.js',
    'home' => 'DashboardClienteCarousel.js',
    'offers' => 'OfertasCliente.js',
  ])
  @if(isset($clientScripts[$clientPage]) && file_exists(public_path('assets/js/Client/'.$clientScripts[$clientPage])))
    <script src="{{ asset('assets/js/Client/'.$clientScripts[$clientPage]) }}" defer></script>
  @endif
  @if($clientPage === 'reservations' && ($reservationsEnabled ?? false))
    <script src="{{ asset('assets/js/components/_Modales.js') }}" defer></script>
    <script src="{{ asset('assets/js/Client/_ReservacionesCliente.js') }}" defer></script>
  @endif
  @stack('scripts')
</body>
</html>
