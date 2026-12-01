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
  <link rel="stylesheet" href="{{ asset('assets/css/components/Tarjetas.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components/_Modales.css') }}">
  @php($clientPage = trim($__env->yieldContent('page')))
  @if($clientPage === 'cart')
    <link rel="stylesheet" href="{{ asset('assets/css/client/_CarritoCliente.css') }}">
  @elseif($clientPage === 'favorites')
    <link rel="stylesheet" href="{{ asset('assets/css/client/_FavoritosCliente.css') }}">
  @endif
  @stack('styles')
</head>
<body data-area="client" data-page="@yield('page')">
  @include('components.Notificacion')

  <main class="wrap page">
    @yield('content')
  </main>

  @include('components.NavbarCliente')
  @include('components.ModalReservacion')

  @if($clientPage === 'cart')
    <script src="{{ asset('assets/js/Client/_CarritoCliente.js') }}" defer></script>
  @elseif($clientPage === 'favorites')
    <script src="{{ asset('assets/js/Client/_FavoritosCliente.js') }}" defer></script>
  @endif
  @stack('scripts')
</body>
</html>
