@extends('layouts.LayoutPresentacion')

@section('title', 'Ubicaciones · DAS Panadería')
@section('page', 'ubicaciones')

@section('content')
<main>
<section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Nuestro pan</span><h1>Nuestras ubicaciones<br>exclusivamente para ti</h1></div>
    <div><p class="p-muted">Panes con carácter, hojaldres crujientes y pequeños caprichos. Todo hecho en nuestro obrador.</p><small style="color:var(--olive);font-weight:600">Elaboración diaria · Consulta disponibilidad en tienda</small></div>
</section>

<form class="p-layout" action="{{ route('stores.index') }}" method="GET">
    <aside class="p-filter">
    <h3>Filtro de ubicaciones</h3>
    <h4>Zonas</h4>
    <a class="p-cat {{ !$zona ? 'on' : '' }}" href="{{ route('stores.index') }}">Todas <span>{{ str_pad($zonas->sum(), 2, '0', STR_PAD_LEFT) }}</span></a>
    @foreach($zonas as $nombre => $total)
        <a class="p-cat {{ $zona === $nombre ? 'on' : '' }}" href="{{ route('stores.index', ['zona' => $nombre]) }}">{{ $nombre }} <span>{{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</span></a>
    @endforeach
    @if($zona)<input type="hidden" name="zona" value="{{ $zona }}">@endif
    <p style="text-align:center;margin-top:16px"><a class="p-muted" style="font-size:12px" href="{{ route('stores.index') }}">Limpiar filtros</a></p>
    <div class="p-note"><strong>¿Tienes alguna alergia?</strong>Consulta los ingredientes con nuestro equipo antes de elegir.</div>
    </aside>

    <div>
    <div class="p-tools">
        <label class="p-search"><span class="p-circle">@include('components.Icono', ['n' => 'search'])</span><input type="search" name="q" value="{{ $q }}" placeholder="Buscar un barrio o una dirección…" aria-label="Buscar ubicación"></label>
        <button class="p-btn" type="submit">Buscar</button>
    </div>
    <p class="p-count">{{ $tiendas->count() }} {{ $tiendas->count() === 1 ? 'ubicación' : 'ubicaciones' }}</p>

    <div class="p-grid three">
        @forelse($tiendas as $t)
        <article class="p-store">
            <div class="p-photo">@if($t->imagen)<img src="{{ asset($t->imagen) }}" alt="{{ $t->nombre }}" onerror="this.remove()">@endif<span class="p-pill">{{ $t->etiqueta ?: 'Punto DAS' }}</span></div>
            <h3>{{ $t->nombre }}</h3>
            <p>Dirección: {{ $t->direccion }}</p>
            @if($t->telefono)<p>Teléfono: {{ $t->telefono }}</p>@endif
            <div class="foot">Visítanos <a class="p-circle" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($t->direccion.', '.$t->zona) }}" aria-label="Ver {{ $t->nombre }} en el mapa">@include('components.Icono', ['n' => 'arrow'])</a></div>
        </article>
        @empty
        <p class="p-muted" style="grid-column:1/-1">Aún no tenemos puntos en esa zona.</p>
        @endforelse
    </div>
    </div>
</form>

<section class="p-section">
    <div class="p-card p-sand" id="sugerir">
    <h3 style="font-size:24px;font-weight:600">¿Tienes alguna sugerencia de nueva ubicación?</h3>
    <p class="p-muted">Cuéntanos en qué barrio te gustaría encontrarnos.</p>
    <form class="p-form" action="{{ route('stores.suggest') }}" method="POST" style="max-width:none;grid-template-columns:1fr 1fr auto;align-items:center">
        @csrf
        <input class="p-input" name="barrio" placeholder="Barrio o zona" required maxlength="120">
        <input class="p-input" type="email" name="correo" placeholder="Tu correo (opcional)" maxlength="120">
        <button class="p-btn" type="submit">Enviar</button>
    </form>
    </div>
</section>

<section class="p-section p-cta">
    <div><h2>El buen pan tiene su momento.</h2><p class="p-muted" style="font-size:13px">Horneamos en pequeñas tandas. La selección puede variar a lo largo del día.</p></div>
    <a class="p-btn" href="{{ route('catalog.index') }}">Consulta el catálogo</a>
</section>
</main>
@endsection
