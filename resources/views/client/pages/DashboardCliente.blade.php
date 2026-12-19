@extends('layouts.LayoutCliente')

@section('title', 'Inicio · DAS Panadería')
@section('page', 'home')

@section('content')
  {{-- Dirección y carrito --}}
  <div class="topbar">
    <div class="addr">
      <span class="kicker">Entregar en</span>
      <strong>{{ $direccion ?: 'Agrega tu dirección' }}</strong>
    </div>
    <a class="circle cart-btn" href="{{ route('cart.index') }}" aria-label="Abrir carrito">
      @include('components.Icono', ['n' => 'bag'])
      @if($cartCount > 0)<span class="badge">{{ $cartCount }}</span>@endif
    </a>
  </div>

  {{-- Búsqueda --}}
  <form class="search" action="{{ route('catalog.index') }}" method="GET" role="search" style="margin-top:14px">
    @include('components.Icono', ['n' => 'search'])
    <input type="search" name="q" placeholder="¿Qué se te antoja hoy?" aria-label="Buscar productos">
    <button class="circle" type="submit" aria-label="Buscar">@include('components.Icono', ['n' => 'arrow'])</button>
  </form>

  {{-- Carrusel de promociones --}}
  <section aria-label="Promociones">
    <div class="carousel-track" id="promo-track" role="region" aria-roledescription="carrusel" aria-label="Promociones" tabindex="0">
      <article class="promo p1" id="promo-slide-1" role="group" aria-roledescription="diapositiva" aria-label="1 de 3"><div>
        <span class="tag glass">Recién horneado</span>
        <h2>Un buen día empieza con buen pan.</h2>
        <p>Descubre tus favoritos de DAS y pide algo para compartir.</p>
        <a class="btn btn-white" href="{{ route('catalog.index') }}">Explorar catálogo</a>
      </div></article>
      <article class="promo p2" id="promo-slide-2" role="group" aria-roledescription="diapositiva" aria-label="2 de 3"><div>
        <span class="tag glass">Desayunos virales</span>
        <h2>Lo que todos están pidiendo.</h2>
        <p>Las combinaciones que están dando de qué hablar.</p>
        <a class="btn btn-white" href="{{ route('catalog.index', ['categoria' => 'desayunos-virales']) }}">Ver desayunos</a>
      </div></article>
      <article class="promo p3" id="promo-slide-3" role="group" aria-roledescription="diapositiva" aria-label="3 de 3"><div>
        <span class="tag glass">Crazy deals</span>
        <h2>{{ $cupon ? $cupon->descripcion : 'Ofertas que se acaban rápido.' }}</h2>
        <p>{{ $cupon ? 'Usa el código '.$cupon->codigo.' al pedir.' : 'Aprovecha los precios especiales de hoy.' }}</p>
        <a class="btn btn-white" href="{{ route('offers.index') }}">Ver ofertas</a>
      </div></article>
    </div>
    <div class="dots" id="promo-dots" role="group" aria-label="Elegir promoción">
      <button class="on" type="button" aria-label="Mostrar promoción 1" aria-controls="promo-slide-1" aria-pressed="true"></button>
      <button type="button" aria-label="Mostrar promoción 2" aria-controls="promo-slide-2" aria-pressed="false"></button>
      <button type="button" aria-label="Mostrar promoción 3" aria-controls="promo-slide-3" aria-pressed="false"></button>
    </div>
  </section>

  {{-- Próxima reservación --}}
  @if($proximaReserva)
    <section class="section">
      <div class="card sage" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
        <div><span class="kicker">Tu próxima reserva</span>
          <h3 style="font-size:22px;margin-top:4px">{{ $proximaReserva->fecha->translatedFormat('l j \d\e F') }} · {{ substr($proximaReserva->hora, 0, 5) }}</h3>
          <span class="page-sub" style="margin:0">Mesa para {{ $proximaReserva->personas }}</span></div>
        <a class="btn" href="{{ route('reservations.index') }}">Ver reservaciones</a>
      </div>
    </section>
  @endif

  {{-- Accesos rápidos --}}
  <section class="section" aria-labelledby="quick-title">
    <div class="section-head"><div><span class="kicker">Elige tu antojo</span><h2 id="quick-title">¿Qué se te antoja?</h2></div></div>
    <div class="bento">
      <a class="tile" href="{{ route('catalog.index', ['categoria' => 'desayuno-rapido']) }}">@include('components.Icono', ['n' => 'coffee'])<strong>Desayuno rápido</strong></a>
      <a class="tile" href="{{ route('catalog.index', ['categoria' => 'desayunos-virales']) }}">@include('components.Icono', ['n' => 'spark'])<strong>Desayunos virales</strong></a>
      <a class="tile" href="{{ route('catalog.index', ['categoria' => 'crazy-deals']) }}">@include('components.Icono', ['n' => 'flame'])<strong>Crazy deals</strong></a>
    </div>
  </section>

  {{-- Destacados --}}
  <section class="section" aria-labelledby="feat-title">
    <div class="section-head">
      <div><span class="kicker">Hecho en DAS</span><h2 id="feat-title">Favoritos de la casa</h2></div>
      <a href="{{ route('catalog.index') }}">Ver catálogo</a>
    </div>
    <div class="grid4">
      @forelse($destacados as $product)
        @include('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => $favoriteIds, 'modo' => 'cliente'])
      @empty
        <div class="empty" style="grid-column:1/-1"><h3>Aún no hay productos</h3>Vuelve pronto para ver lo recién horneado.</div>
      @endforelse
    </div>
  </section>

  {{-- Métodos de pago --}}
  <section class="section" aria-labelledby="pay-title">
    <div class="section-head"><div><span class="kicker">Pagos</span><h2 id="pay-title">Tus métodos de pago</h2></div><a href="{{ route('account.show') }}">Administrar</a></div>
    <div class="card dark" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
      @if($tarjetas->isEmpty())
        <div style="display:flex;align-items:center;gap:14px"><span class="circle" style="background:rgba(255,255,255,.12)">@include('components.Icono', ['n' => 'card'])</span>
          <div><strong>Aún no tienes métodos guardados</strong><div style="opacity:.65;font-size:13px">{{ $paymentGatewayConfigured ? 'Puedes administrar métodos tokenizados en tu billetera.' : 'La pasarela de pago aún no está configurada.' }}</div></div></div>
        <a class="btn btn-white" href="{{ route('wallet.index') }}">Ver billetera</a>
      @else
        @foreach($tarjetas as $t)
          <div style="display:flex;align-items:center;gap:14px"><span class="circle" style="background:rgba(255,255,255,.12)">@include('components.Icono', ['n' => 'card'])</span>
            <div><strong>{{ $t->marca }} •••• {{ $t->ultimos4 }}</strong><div style="opacity:.65;font-size:13px">@if($t->principal)Principal · @endif{{ $t->mes_vencimiento && $t->ano_vencimiento ? sprintf('%02d/%04d', $t->mes_vencimiento, $t->ano_vencimiento) : 'Sin vencimiento disponible' }}</div></div></div>
        @endforeach
      @endif
    </div>
  </section>
@endsection
