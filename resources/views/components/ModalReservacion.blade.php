{{-- Se abre con cualquier elemento que tenga data-open="modal-reserva" --}}
@php
$horas = [];
  for ($m = 7 * 60 + 30; $m <= 19 * 60 + 30; $m += 30) { $horas[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60); }
@endphp
<div class="modal" id="modal-reserva" role="dialog" aria-modal="true" aria-labelledby="reserva-title">
<div class="modal-box">
    <div class="modal-head">
    <h2 id="reserva-title">Reservar mesa</h2>
    <button class="circle soft" type="button" data-close aria-label="Cerrar">@include('components.Icono', ['n' => 'x'])</button>
    </div>
    <form action="{{ route('reservations.store') }}" method="POST">
    @csrf
    <div class="two">
        <div class="field"><label for="r-fecha">Día</label><input class="input" id="r-fecha" type="date" name="fecha" min="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" required></div>
        <div class="field"><label for="r-hora">Hora</label>
        <select class="input" id="r-hora" name="hora" required>@foreach($horas as $h)<option value="{{ $h }}">{{ $h }}</option>@endforeach</select></div>
    </div>
    <div class="field"><label for="r-personas">Personas</label><input class="input" id="r-personas" type="number" name="personas" min="1" max="12" value="2" required></div>
    <div class="field"><label for="r-notas">Notas (opcional)</label><textarea class="input" id="r-notas" name="notas" maxlength="255" placeholder="Cumpleaños, silla para bebé…"></textarea></div>
    <button class="btn btn-block" type="submit">Confirmar reserva</button>
    </form>
</div>
</div>
