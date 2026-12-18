<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#232620">
  <title>@yield('title', 'Administración') · DAS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components/_Modales.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin/_DashboardAdministrador.css') }}">
  @foreach([
    '_ProductosAdministrador.css', '_InventarioAdministrador.css', '_PedidosAdministrador.css',
    '_ReservacionesAdministrador.css', '_MesasAdministrador.css', '_CuponesAdministrador.css',
    '_VentasAdministrador.css', '_EgresosAdministrador.css',
  ] as $style)
    <link rel="stylesheet" href="{{ asset('assets/css/admin/'.$style) }}">
  @endforeach
  @stack('styles')
</head>
<body class="admin" data-area="admin" data-page="@yield('page')">
  @include('components.Notificacion')
  <div class="side-overlay" aria-hidden="true"></div>
  <div class="admin-shell">
    <header class="admin-topbar">
      <button class="admin-menu-btn" type="button" aria-label="Abrir menú" aria-expanded="false">@include('components.Icono', ['n' => 'menu'])</button>
      <span class="brand-mini">DAS · ADMINISTRACIÓN</span>
    </header>
    @include('components.NavbarAdministrador')
    <main class="admin-main">
      <h1 class="page-title">@yield('title')</h1>
      <p class="page-sub">@yield('subtitle')</p>
      @yield('content')
    </main>
  </div>
  <script src="{{ asset('assets/js/admin/_DashboardAdministrador.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
