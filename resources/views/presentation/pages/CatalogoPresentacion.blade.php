@extends('layouts.LayoutPresentacion')

@section('title', 'Nuestro catálogo · DAS Panadería')
@section('page', 'catalogo')

@section('content')
<main>
  <section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Nuestro pan</span><h1>Tu próximo favorito<br>está aquí.</h1></div>
    <div><p class="p-muted">Panes con carácter, hojaldres crujientes y pequeños caprichos. Todo hecho en nuestro obrador.</p><small style="color:var(--olive);font-weight:600">Elaboración diaria · Consulta disponibilidad en tienda</small></div>
  </section>

  <form class="p-layout" action="{{ route('catalog.index') }}" method="GET">
    <aside class="p-filter">
      <h3>A tu gusto</h3>
      <h4>Categorías</h4>
      <a class="p-cat {{ !$categoriaActiva ? 'on' : '' }}" href="{{ route('catalog.index') }}">Todo el obrador <span>{{ str_pad($categorias->sum('productos_count'), 2, '0', STR_PAD_LEFT) }}</span></a>
      @foreach($categorias as $c)
        <a class="p-cat {{ $categoriaActiva && $categoriaActiva->id === $c->id ? 'on' : '' }}" href="{{ route('catalog.index', ['categoria' => \Illuminate\Support\Str::slug($c->nombre)]) }}">{{ $c->nombre }} <span>{{ str_pad($c->productos_count, 2, '0', STR_PAD_LEFT) }}</span></a>
      @endforeach

      <h4>Precio máximo</h4>
      <input type="range" name="precio_max" min="1000" max="{{ $precioTope }}" step="500" value="{{ $precioMax ?? $precioTope }}" style="width:100%;accent-color:var(--olive)" aria-label="Precio máximo">
      <small class="p-muted">${{ number_format($precioMax ?? $precioTope, 0, ',', '.') }}</small>

      @if($categoriaActiva)<input type="hidden" name="categoria" value="{{ \Illuminate\Support\Str::slug($categoriaActiva->nombre) }}">@endif
      <p style="margin:18px 0 6px"><button class="p-btn soft" type="submit">Aplicar filtros @include('components.Icono', ['n' => 'arrow'])</button></p>
      <p style="text-align:center"><a class="p-muted" style="font-size:12px" href="{{ route('catalog.index') }}">Limpiar filtros</a></p>
      <div class="p-note"><strong>¿Tienes alguna alergia?</strong>Consulta los ingredientes con nuestro equipo antes de elegir.</div>
    </aside>

    <div>
      <div class="p-tools">
        <label class="p-search"><span class="p-circle">@include('components.Icono', ['n' => 'search'])</span><input type="search" name="q" value="{{ $q }}" placeholder="Buscar pan, croissant, ingredientes…" aria-label="Buscar"></label>
        <select class="p-select" name="orden" onchange="this.form.submit()" aria-label="Ordenar">
          <option value="recomendados" @selected($orden === 'recomendados')>Recomendados</option>
          <option value="precio_asc" @selected($orden === 'precio_asc')>Precio: menor a mayor</option>
          <option value="precio_desc" @selected($orden === 'precio_desc')>Precio: mayor a menor</option>
          <option value="nuevos" @selected($orden === 'nuevos')>Más nuevos</option>
        </select>
      </div>
      <p class="p-count">{{ $products->count() }} {{ $products->count() === 1 ? 'producto' : 'productos' }} · Hechos con calma</p>

      <div class="p-grid three">
        @forelse($products as $p)
          <article class="p-prod">
            <div class="pic">
              @if($p->imagen_url)<img src="{{ $p->imagen_url }}" alt="{{ $p->nombre }}" loading="lazy" onerror="this.style.display='none'">@endif
              @if($p->categoria)<span class="p-pill">{{ $p->categoria->nombre }}</span>@endif
            </div>
            <h3>{{ $p->nombre }}</h3>
            <p>{{ $p->descripcion ?: 'Hecho a mano cada mañana.' }}</p>
            <div class="foot"><strong>${{ number_format($p->precio_venta, 0, ',', '.') }}</strong>
              <a class="p-circle" href="{{ route('login') }}" aria-label="Inicia sesión para pedir">@include('components.Icono', ['n' => 'arrow'])</a></div>
          </article>
        @empty
          <p class="p-muted" style="grid-column:1/-1">No encontramos productos con esos filtros. Prueba con otra búsqueda.</p>
        @endforelse
      </div>
      <p class="p-muted" style="text-align:center;font-size:13px;margin-top:26px">Has visto todo el obrador. ¿Tienes algún favorito que no está?</p>
    </div>
  </form>
</main>
@endsection
