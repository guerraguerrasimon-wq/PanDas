@extends('layouts.LayoutPresentacion')

@section('title', 'DAS Panadería · Buenos días. Mejor pan.')
@section('page', 'inicio')

@section('content')
<main>
<section class="p-hero">
    <div class="p-card p-sage">
    <span class="p-eyebrow">Pan artesano. Sin atajos.</span>
    <h1>Buenos días.<br>Mejor pan.</h1>
    <p class="p-muted" style="max-width:380px">Masa madre, ingredientes honestos y el tiempo que cada hogaza necesita. Así empieza el día en DAS.</p>
    <p style="margin:26px 0 18px"><a class="p-btn" href="{{ route('catalog.index') }}">Descubre nuestro pan @include('components.Icono', ['n' => 'arrow'])</a></p>
    <small class="p-muted">Elaborado cada mañana, aquí en nuestro obrador.</small>
    </div>
    <div class="p-photo">
    <img src="{{ asset('assets/images/presentation/hogaza-masa-madre.jpg') }}" alt="Hogaza de masa madre recién horneada">
    <div class="p-float">
        <div><small>La firma de la casa</small><strong>Hogaza de masa madre</strong><div class="p-muted" style="font-size:12px">Corteza crujiente, interior de otro mundo.</div></div>
        <a class="p-circle" href="{{ route('catalog.index') }}" aria-label="Ver catálogo">@include('components.Icono', ['n' => 'arrow'])</a>
    </div>
    </div>
</section>

<div class="p-four">
    <div><span>01</span>Harinas seleccionadas</div>
    <div><span>02</span>Fermentación natural</div>
    <div><span>03</span>Hecho a mano</div>
    <div><span>04</span>Horneado cada día</div>
</div>

<section class="p-bento">
    <div class="p-card p-olive">
    <h3 style="font-size:28px;max-width:280px">El ingrediente que no se puede acelerar.</h3>
    <div style="display:flex;align-items:end;gap:18px"><span class="p-big">24 h</span><span style="font-size:13px;opacity:.8">de fermentación lenta.<br>Más sabor, mejor textura.</span></div>
    </div>
    <div class="p-card p-white"><span class="p-circle" style="margin-bottom:16px">@include('components.Icono', ['n' => 'bread'])</span><h3>Poco, pero bueno.</h3><p class="p-muted">Harina, agua y sal.<br>Lo demás es oficio.</p></div>
    <div class="p-card p-sand"><span class="p-circle" style="margin-bottom:16px">@include('components.Icono', ['n' => 'pin'])</span><h3>Tu pan de barrio.</h3><p class="p-muted">Un pequeño ritual.<br>Un lugar al que volver.</p></div>
</section>

<section class="p-section">
    <div class="p-head">
    <div><span class="p-eyebrow">Recién salidos del horno</span><h2>Los de siempre. Tus favoritos.</h2></div>
    <a class="p-btn soft" href="{{ route('catalog.index') }}">Ver todo el catálogo @include('components.Icono', ['n' => 'arrow'])</a>
    </div>
    <div class="p-grid">
    @forelse($destacados as $p)
        <article class="p-prod">
        <div class="pic">
            @if($p->imagen_url)<img src="{{ $p->imagen_url }}" alt="{{ $p->nombre }}" loading="lazy" onerror="this.style.display='none'">@endif
            @if($p->categoria)<span class="p-pill">{{ $p->categoria->nombre }}</span>@endif
        </div>
        <h3>{{ $p->nombre }}</h3>
        <p>{{ $p->descripcion ?: 'Hecho a mano cada mañana.' }}</p>
        <div class="foot"><strong>${{ number_format($p->precio_venta, 0, ',', '.') }}</strong>
            <a class="p-circle" href="{{ route('login') }}" aria-label="Inicia sesión para pedir {{ $p->nombre }}">@include('components.Icono', ['n' => 'arrow'])</a></div>
        </article>
    @empty
        <p class="p-muted">Muy pronto verás aquí lo que sale del horno.</p>
    @endforelse
    </div>
</section>

<section class="p-section p-split">
    <div class="p-photo"><img src="{{ asset('assets/images/presentation/obrador.jpg') }}" alt="Manos amasando en el obrador"></div>
    <div class="p-card">
    <span class="p-eyebrow">Dentro de DAS</span>
    <h2>Manos a la masa.<br>Corazón en el barrio.</h2>
    <p class="p-muted">Antes de que la ciudad despierte, nuestro obrador ya está en marcha. Amasamos a mano y horneamos en pequeñas tandas para que el pan llegue como tiene que llegar.</p>
    <p><a class="p-btn soft" href="{{ route('about') }}">Conoce el obrador @include('components.Icono', ['n' => 'arrow'])</a></p>
    </div>
</section>

<section class="p-section">
    <h2 style="font-size:clamp(26px,4vw,36px);font-weight:500">El buen pan, sin complicaciones.</h2>
    <div class="p-steps">
    <div class="p-step"><b>01</b><div><strong>Encuentra tu favorito</strong><span>Explora panes, bollería y dulces.</span></div></div>
    <div class="p-step"><b>02</b><div><strong>Elige con tranquilidad</strong><span>Consulta ingredientes y disponibilidad.</span></div></div>
    <div class="p-step"><b>03</b><div><strong>Pásate por DAS</strong><span>Te esperamos con el horno encendido.</span></div></div>
    </div>
</section>

<section class="p-section p-cta">
    <div><h2>Siempre hay un buen motivo para pasar por DAS.</h2><p class="p-muted" style="font-size:13px">Lun–sáb · 07:30–20:00 &nbsp;/&nbsp; Dom · 08:00–14:00</p></div>
    <div><a class="p-btn" href="{{ route('stores.index') }}">Encuentra tu DAS</a><p class="p-muted" style="font-size:12px">Pan recién hecho. Te esperamos.</p></div>
</section>
</main>
@endsection
