@extends('layouts.LayoutCliente')

@section('title', 'Reservaciones · DAS Panadería')
@section('page', 'reservations')

@php $estados = ['PENDIENTE' => ['Pendiente', 'warn'], 'CONFIRMADA' => ['Confirmada', 'ok'], 'CANCELADA' => ['Cancelada', 'bad'], 'COMPLETADA' => ['Completada', '']]; @endphp

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
    <div><h1 class="page-title">Reservaciones</h1><p class="page-sub" style="margin:0">Tus mesas de hoy, mañana o cuando quieras.</p></div>
    <button class="btn" type="button" data-open="modal-reserva">@include('components.Icono', ['n' => 'plus']) Nueva reserva</button>
  </div>

  <section class="section">
    <div class="section-head"><h2>Próximas</h2></div>
    <div class="list">
      @forelse($proximas as $r)
        <div class="row">
          <div class="thumb" style="background:var(--olive);color:#fff;flex-direction:column;line-height:1.1"><strong style="font-size:22px">{{ $r->fecha->format('d') }}</strong><span style="font-size:11px">{{ $r->fecha->translatedFormat('M') }}</span></div>
          <div class="info"><h3>{{ $r->fecha->isToday() ? 'Hoy' : ($r->fecha->isTomorrow() ? 'Mañana' : $r->fecha->translatedFormat('l')) }} · {{ substr($r->hora, 0, 5) }}</h3>
            <span>Mesa para {{ $r->personas }}@if($r->notas) · {{ $r->notas }}@endif</span></div>
          <span class="tag {{ $estados[$r->estado][1] }}">{{ $estados[$r->estado][0] }}</span>
          <form action="{{ route('reservations.cancel', $r) }}" method="POST" onsubmit="return confirm('¿Cancelar esta reserva?')">@csrf @method('PATCH')<button class="btn btn-danger mini" type="submit">Cancelar</button></form>
        </div>
      @empty
        <div class="empty"><span class="ico">@include('components.Icono', ['n' => 'calendar'])</span><h3>No tienes reservas pendientes</h3>Reserva una mesa y te esperamos con el horno encendido.<br><button class="btn" type="button" data-open="modal-reserva">Reservar mesa</button></div>
      @endforelse
    </div>
  </section>

  @if($anteriores->count())
    <section class="section">
      <div class="section-head"><h2>Anteriores</h2></div>
      <div class="list">
        @foreach($anteriores as $r)
          <div class="row">
            <div class="thumb">@include('components.Icono', ['n' => 'clock'])</div>
            <div class="info"><h3>{{ $r->fecha->translatedFormat('j \d\e F, Y') }} · {{ substr($r->hora, 0, 5) }}</h3><span>Mesa para {{ $r->personas }}</span></div>
            <span class="tag {{ $estados[$r->estado][1] }}">{{ $estados[$r->estado][0] }}</span>
          </div>
        @endforeach
      </div>
    </section>
  @endif
@endsection
