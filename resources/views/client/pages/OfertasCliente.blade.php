@extends('layouts.LayoutCliente')

@section('title', 'Ofertas · DAS Panadería')
@section('page', 'offers')

@php
  $texto = fn ($c) => $c->tipo === 'PORCENTAJE' ? rtrim(rtrim(number_format($c->valor, 2, '.', ''), '0'), '.').'% de descuento' : '$'.number_format($c->valor, 0, ',', '.').' de descuento';
@endphp

@section('content')
  <h1 class="page-title">Ofertas</h1>
  <p class="page-sub">Cupones y promociones para ti. Copia el código y úsalo al pedir.</p>

  <section>
    <div class="section-head"><h2>Cupones activos</h2></div>
    <div class="bento" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr))">
      @forelse($activos as $c)
        <div class="card {{ $loop->first ? 'olive' : '' }}" style="display:grid;gap:10px">
          <span class="tag glass" style="width:fit-content">{{ $texto($c) }}</span>
          <h3 style="font-size:22px">{{ $c->descripcion }}</h3>
          <span style="opacity:.75;font-size:13px">Hasta el {{ $c->vigente_hasta->translatedFormat('j \d\e F') }}</span>
          <button class="btn {{ $loop->first ? 'btn-white' : 'btn-soft' }}" type="button" data-copy="{{ $c->codigo }}" aria-label="Copiar código {{ $c->codigo }}">{{ $c->codigo }}</button>
        </div>
      @empty
        <div class="empty" style="grid-column:1/-1"><span class="ico">@include('components.Icono', ['n' => 'ticket'])</span><h3>No hay cupones por ahora</h3>Vuelve pronto: siempre hay algo rico por llegar.</div>
      @endforelse
    </div>
  </section>

  @if($proximos->count())
    <section class="section">
      <div class="section-head"><h2>Próximamente</h2></div>
      <div class="list">
        @foreach($proximos as $c)
          <div class="row"><div class="thumb" style="background:var(--sand)">@include('components.Icono', ['n' => 'calendar'])</div>
            <div class="info"><h3>{{ $c->descripcion }}</h3><span>{{ $texto($c) }} · desde el {{ $c->vigente_desde->translatedFormat('j \d\e F') }}</span></div></div>
        @endforeach
      </div>
    </section>
  @endif
@endsection
