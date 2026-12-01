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
  <link rel="stylesheet" href="{{ asset('assets/css/admin/_DashboardAdministrador.css') }}">
  @php($adminPage = trim($__env->yieldContent('page')))
  @php($adminStyles = [
    'productos' => ['_ProductosAdministrador.css'],
    'inventario' => ['_InventarioAdministrador.css'],
    'pedidos' => ['_PedidosAdministrador.css'],
    'reservaciones' => ['_ReservacionesAdministrador.css'],
    'mesas' => ['_MesasAdministrador.css'],
    'cupones' => ['_CuponesAdministrador.css'],
    'ventas' => ['_VentasAdministrador.css'],
    'egresos' => ['_EgresosAdministrador.css'],
  ])
  @foreach($adminStyles[$adminPage] ?? [] as $style)
    <link rel="stylesheet" href="{{ asset('assets/css/admin/'.$style) }}">
  @endforeach
  @stack('styles')
</head>
<body class="admin" data-area="admin" data-page="@yield('page')">
  @include('components.Notificacion')
  <div class="admin-shell">
    @include('components.NavbarAdministrador')
    <main class="admin-main">
      <h1 class="page-title">@yield('title')</h1>
      <p class="page-sub">@yield('subtitle')</p>
      @yield('content')
    </main>
  </div>
  @php($adminScripts = ['dashboard' => '_DashboardAdministrador.js', 'inventario' => '_InventarioAdministrador.js', 'mesas' => '_MesasAdministrador.js', 'ventas' => '_VentasAdministrador.js', 'egresos' => '_EgresosAdministrador.js'])
  @if(isset($adminScripts[$adminPage]) && file_exists(public_path('assets/js/admin/'.$adminScripts[$adminPage])))
    <script src="{{ asset('assets/js/admin/'.$adminScripts[$adminPage]) }}" defer></script>
  @endif
  @stack('scripts')
</body>
</html>
