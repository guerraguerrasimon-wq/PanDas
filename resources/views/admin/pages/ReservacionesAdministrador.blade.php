@extends('layouts.LayoutAdministrador')

@section('title', 'Reservaciones')
@section('subtitle', 'Confirma o cancela las reservas de los clientes y asígnales mesa.')
@section('page', 'reservaciones')

@section('content')
  @unless($reservationsEnabled)
    <div class="empty" role="status"><h3>Reservaciones no disponibles</h3>La estructura de reservas aún no está desplegada en esta base de datos.</div>
  @else
  @php
    $tags = ['PENDIENTE' => 'warn', 'CONFIRMADA' => 'ok', 'RECHAZADA' => 'bad', 'CANCELADA' => 'bad', 'COMPLETADA' => ''];
    $filas = $reservas->map(function ($r) use ($mesas, $tags) {
      $opts = '<option value="">Sin mesa</option>';
      foreach ($mesas as $m) { $opts .= '<option value="'.$m->id.'"'.($r->mesa_id == $m->id ? ' selected' : '').'>'.e($m->nombre).' ('.$m->capacidad.')</option>'; }
      $estados = '';
      $allowed = $r->estado === 'PENDIENTE'
        ? ['PENDIENTE', 'CONFIRMADA', 'RECHAZADA', 'CANCELADA']
        : ($r->estado === 'CONFIRMADA' ? ['CONFIRMADA', 'COMPLETADA', 'CANCELADA'] : [$r->estado]);
      foreach ($allowed as $s) { $estados .= '<option'.($r->estado === $s ? ' selected' : '').'>'.$s.'</option>'; }
      $form = '<form class="t-actions" method="POST" action="'.route('admin.reservaciones.actualizar', $r->id).'">'.csrf_field().method_field('PATCH')
            .'<select class="input" name="mesa_id" style="padding:8px 12px;width:auto">'.$opts.'</select>'
            .'<select class="input" name="estado" style="padding:8px 12px;width:auto">'.$estados.'</select><button class="btn mini" type="submit">Guardar</button></form>';
      return [
        $r->fecha->translatedFormat('D j M').' · '.substr($r->hora, 0, 5),
        e($r->user->name),
        e($r->mesa->nombre),
        $r->personas,
        '<span class="tag '.($tags[$r->estado] ?? '').'">'.$r->estado.'</span>',
        $form,
      ];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['Cuándo', 'Cliente', 'Mesa', 'Personas', 'Estado', 'Gestionar'], 'filas' => $filas, 'vacio' => 'No hay reservaciones.'])
  @endunless
@endsection
