@extends('layouts.LayoutCliente')

@section('title', 'Reservaciones · DAS Panadería')
@section('page', 'reservations')

@php $estados = [
  'PENDIENTE' => ['Pendiente de confirmación', 'warn'],
  'CONFIRMADA' => ['Confirmada', 'ok'],
  'RECHAZADA' => ['No disponible', 'bad'],
  'CANCELADA' => ['Cancelada', 'bad'],
  'COMPLETADA' => ['Completada', ''],
]; @endphp

@section('content')
  <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
    <div><h1 class="page-title">Reservaciones</h1><p class="page-sub" style="margin:0">Tus mesas de hoy, mañana o cuando quieras.</p></div>
    @if($reservationsEnabled && $reservationTablesAvailable)
      <button class="btn" type="button" data-modal-open="#modal-reserva">@include('components.Icono', ['n' => 'plus']) Nueva reservación</button>
    @endif
  </div>

  @unless($reservationsEnabled)
    <div class="empty" role="status"><h3>Reservaciones no disponibles</h3>La estructura de reservas aún no está desplegada en esta base de datos.</div>
  @endunless
  @if($reservationsEnabled && ! $reservationTablesAvailable)
    <div class="empty" role="status"><h3>Mesas en preparación</h3>Por el momento no hay mesas activas configuradas. Inténtalo más tarde.</div>
  @endif

  @if($reservationsEnabled)
  <section class="section">
    <div class="section-head"><h2>Próximas</h2></div>
    <div class="list">
      @forelse($proximas as $r)
        <div class="row">
          <div class="thumb" style="background:var(--olive);color:#fff;flex-direction:column;line-height:1.1"><strong style="font-size:22px">{{ $r->fecha->format('d') }}</strong><span style="font-size:11px">{{ $r->fecha->translatedFormat('M') }}</span></div>
          <div class="info">
            <h3>{{ $r->fecha->isToday() ? 'Hoy' : ($r->fecha->isTomorrow() ? 'Mañana' : $r->fecha->translatedFormat('l')) }} · {{ substr($r->hora, 0, 5) }}</h3>
            <span>
              Mesa {{ $r->mesa->nombre }} · {{ $r->personas }} personas
              @if($r->notas)
                · {{ $r->notas }}
              @endif
            </span>
          </div>
          <span class="tag {{ $estados[$r->estado][1] }}">{{ $estados[$r->estado][0] }}</span>
          @if($r->canBeCancelled())
            <form action="{{ route('reservations.cancel', $r) }}" method="POST" onsubmit="return confirm('¿Cancelar esta reservación?')">@csrf @method('PATCH')<button class="btn btn-danger mini" type="submit">Cancelar</button></form>
          @endif
        </div>
      @empty
        <div class="empty"><span class="ico">@include('components.Icono', ['n' => 'calendar'])</span><h3>No tienes reservaciones próximas</h3>Reserva una mesa y te esperamos con el horno encendido.@if($reservationTablesAvailable)<br><button class="btn" type="button" data-modal-open="#modal-reserva">Reservar mesa</button>@endif</div>
      @endforelse
    </div>
  </section>

  @if($anteriores->count())
    <section class="section">
      <div class="section-head"><h2>Historial</h2></div>
      <div class="list">
        @foreach($anteriores as $r)
          <div class="row">
            <div class="thumb">@include('components.Icono', ['n' => 'clock'])</div>
            <div class="info"><h3>{{ $r->fecha->translatedFormat('j \d\e F, Y') }} · {{ substr($r->hora, 0, 5) }}</h3><span>Mesa {{ $r->mesa->nombre }} · {{ $r->personas }} personas</span></div>
            <span class="tag {{ $estados[$r->estado][1] }}">{{ $estados[$r->estado][0] }}</span>
          </div>
        @endforeach
      </div>
    </section>
  @endif
  @endif
@endsection
