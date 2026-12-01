<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f5f4ee">
  <title>@yield('title', 'DAS Panadería')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/presentation/InicioPresentacion.css') }}">
  @if(trim($__env->yieldContent('page')) === 'catalogo')
    <link rel="stylesheet" href="{{ asset('assets/css/presentation/CatalogoPresentacion.css') }}">
  @endif
  @stack('styles')
</head>
<body class="p-body" data-area="presentation" data-page="@yield('page')">
  <div class="p-wrap">
    @include('components.NavbarPresentacion')
    @if(session('ok'))<div class="p-flash">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="p-flash err">{{ $errors->first() }}</div>@endif

    @yield('content')

    @include('components.FooterPresentacion')
  </div>
  <script src="{{ asset('assets/js/global.js') }}" defer></script>
  <script src="{{ asset('assets/js/components/navbar.js') }}" defer></script>
  @if(trim($__env->yieldContent('page')) === 'catalogo')
    <script src="{{ asset('assets/js/presentation/CatalogoPresentacion.js') }}" defer></script>
  @else
    <script src="{{ asset('assets/js/presentation/InicioPresentacion.js') }}" defer></script>
  @endif
  @stack('scripts')
</body>
</html>
