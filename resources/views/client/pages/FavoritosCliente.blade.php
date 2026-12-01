@extends('layouts.LayoutCliente')

@section('title', 'Favoritos · DAS Panadería')
@section('page', 'favorites')

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
    <div><h1 class="page-title">Mis favoritos</h1><p class="page-sub" style="margin:0">Siguen disponibles en el catálogo.</p></div>
    @if($favorites->count())
      <form action="{{ route('favorites.addAll') }}" method="POST">@csrf<button class="btn" type="submit">@include('components.Icono', ['n' => 'bag']) Agregar todos al carrito</button></form>
    @endif
  </div>

  <div class="list" style="margin-top:22px">
    @forelse($favorites as $fav)
      @php $p = $fav->product; @endphp
      <div class="row">
        <div class="thumb">@if($p->imagen_url)<img src="{{ $p->imagen_url }}" alt="{{ $p->nombre }}" loading="lazy" onerror="this.style.display='none'">@else @include('components.Icono', ['n' => 'bread']) @endif</div>
        <div class="info"><h3>{{ $p->nombre }}</h3><span>${{ number_format($p->precio_venta, 0, ',', '.') }}</span></div>
        <form action="{{ route('favorites.toggle', $p) }}" method="POST">@csrf<button class="circle soft on" type="submit" aria-label="Quitar {{ $p->nombre }} de favoritos">@include('components.Icono', ['n' => 'heart'])</button></form>
        <form action="{{ route('cart.add', $p) }}" method="POST">@csrf<button class="circle" type="submit" aria-label="Agregar {{ $p->nombre }} al carrito">@include('components.Icono', ['n' => 'plus'])</button></form>
      </div>
    @empty
      <div class="empty"><span class="ico">@include('components.Icono', ['n' => 'heart'])</span><h3>Aún no tienes favoritos</h3>Toca el corazón en un producto y lo verás aquí.<br><a class="btn" href="{{ route('catalog.index') }}">Ir al catálogo</a></div>
    @endforelse
  </div>

  @if($favorites->isEmpty() && $sugeridos->count())
    <section class="section">
      <div class="section-head"><div><span class="kicker">Para empezar</span><h2>Los más pedidos</h2></div></div>
      <div class="grid4">@foreach($sugeridos as $product)@include('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => [], 'modo' => 'cliente'])@endforeach</div>
    </section>
  @endif
@endsection
