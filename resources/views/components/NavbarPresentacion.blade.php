@php $pg = trim($__env->yieldContent('page')); @endphp
<header class="p-nav">
  <a class="p-logo" href="{{ route('home') }}" aria-label="DAS Panadería, inicio">DAS<small>PANADERÍA</small></a>

  <nav class="p-links" id="p-links" aria-label="Principal">
    <a href="{{ route('home') }}" class="{{ $pg === 'inicio' ? 'on' : '' }}">Inicio</a>
    <a href="{{ route('catalog.index') }}" class="{{ $pg === 'catalogo' ? 'on' : '' }}">Nuestro catálogo</a>
    <a href="{{ route('about') }}" class="{{ $pg === 'nosotros' ? 'on' : '' }}">El obrador</a>
    <a href="{{ route('stores.index') }}" class="{{ $pg === 'ubicaciones' ? 'on' : '' }}">Visítanos</a>
    <a href="{{ route('contact.index') }}" class="{{ $pg === 'contacto' ? 'on' : '' }}">Contacto</a>
  </nav>

  <div class="p-actions">
    @auth
      <a class="p-btn" href="{{ route('home') }}">Mi cuenta @include('components.Icono', ['n' => 'arrow'])</a>
    @else
      <a class="p-btn soft" href="{{ route('register') }}">Registrarse @include('components.Icono', ['n' => 'arrow'])</a>
      <a class="p-btn soft" href="{{ route('login') }}">Iniciar sesión @include('components.Icono', ['n' => 'arrow'])</a>
    @endauth
    <button class="p-circle p-menu-btn" id="p-menu-btn" type="button" aria-label="Abrir menú">@include('components.Icono', ['n' => 'menu'])</button>
  </div>
</header>
