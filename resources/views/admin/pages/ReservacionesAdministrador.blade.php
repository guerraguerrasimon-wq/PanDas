@extends('layouts.LayoutAdministrador')

@section('title', 'Reservaciones')
@section('subtitle', 'Confirma o cancela las reservas de los clientes y asígnales mesa.')
@section('page', 'reservaciones')

@section('content')
  @php
    $tags = ['PENDIENTE' => 'warn', 'CONFIRMADA' => 'ok', 'CANCELADA' => 'bad', 'COMPLETADA' => ''];
    $filas = $reservas->map(function ($r) use ($mesas, $tags) {
      $opts = '<option value="">Sin mesa</option>';
      foreach ($mesas as $m) { $opts .= '<option value="'.$m->id.'"'.($r->mesa_id == $m->id ? ' selected' : '').'>'.e($m->nombre).' ('.$m->capacidad.')</option>'; }
      $estados = '';
      foreach (['PENDIENTE', 'CONFIRMADA', 'COMPLETADA', 'CANCELADA'] as $s) { $estados .= '<option'.($r->estado === $s ? ' selected' : '').'>'.$s.'</option>'; }
      $form = '<form class="t-actions" method="POST" action="'.route('admin.reservaciones.actualizar', $r->id).'">'.csrf_field().method_field('PATCH')
            .'<select class="input" name="mesa_id" style="padding:8px 12px;width:auto">'.$opts.'</select>'
            .'<select class="input" name="estado" style="padding:8px 12px;width:auto">'.$estados.'</select><button class="btn mini" type="submit">Guardar</button></form>';
      return [\Illuminate\Support\Carbon::parse($r->fecha)->translatedFormat('D j M').' · '.substr($r->hora, 0, 5), e($r->cliente), $r->personas, '<span class="tag '.$tags[$r->estado].'">'.$r->estado.'</span>', $form];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['Cuándo', 'Cliente', 'Personas', 'Estado', 'Gestionar'], 'filas' => $filas, 'vacio' => 'No hay reservas.'])
@endsection
