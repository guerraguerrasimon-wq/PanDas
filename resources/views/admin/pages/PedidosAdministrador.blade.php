@extends('layouts.LayoutAdministrador')

@section('title', 'Pedidos')
@section('subtitle', 'Pedidos hechos desde la web. Cambia el estado para avisar al cliente.')
@section('page', 'pedidos')

@section('content')
  @php
    $estados = ['PENDIENTE' => 'Pendiente', 'PREPARANDO' => 'Preparando', 'EN_CAMINO' => 'En camino', 'ENTREGADO' => 'Entregado', 'CANCELADO' => 'Cancelado'];
    $filas = $pedidos->map(function ($o) use ($estados) {
      $opts = '';
      foreach ($estados as $k => $l) { $opts .= '<option value="'.$k.'"'.($o->estado === $k ? ' selected' : '').'>'.$l.'</option>'; }
      $form = '<form class="t-actions" method="POST" action="'.route('admin.pedidos.estado', $o->id).'">'.csrf_field().method_field('PATCH').'<select class="input" name="estado" style="padding:8px 12px;width:auto">'.$opts.'</select><button class="btn mini" type="submit">Guardar</button></form>';
      return ['#'.$o->id, e($o->cliente), e($o->direccion_entrega ?: '—'), \Illuminate\Support\Carbon::parse($o->creado_en)->translatedFormat('j M, H:i'), '$'.number_format($o->total, 0, ',', '.'), $form];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['#', 'Cliente', 'Entrega', 'Fecha', 'Total', 'Estado'], 'filas' => $filas, 'vacio' => 'Todavía no hay pedidos.'])
@endsection
