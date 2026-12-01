@extends('layouts.LayoutAdministrador')

@section('title', 'Cupones')
@section('subtitle', 'Descuentos que los clientes ven en Ofertas.')
@section('page', 'cupones')

@section('content')
  <details class="card form-card">
    <summary>@include('components.Icono', ['n' => 'plus']) Nuevo cupón</summary>
    <form class="body" action="{{ route('admin.cupones.store') }}" method="POST">
      @csrf
      <div class="field"><label>Código</label><input class="input" name="codigo" placeholder="PAN10" required maxlength="30" style="text-transform:uppercase"></div>
      <div class="field"><label>Tipo</label><select class="input" name="tipo"><option value="PORCENTAJE">Porcentaje (%)</option><option value="VALOR">Valor fijo ($)</option></select></div>
      <div class="field"><label>Valor</label><input class="input" type="number" name="valor" min="1" step="any" required></div>
      <div class="field"><label>Desde</label><input class="input" type="date" name="vigente_desde" value="{{ now()->toDateString() }}" required></div>
      <div class="field"><label>Hasta</label><input class="input" type="date" name="vigente_hasta" value="{{ now()->addMonth()->toDateString() }}" required></div>
      <div class="field"><label>Descripción</label><input class="input" name="descripcion" placeholder="10% en tu primer pedido" required maxlength="160"></div>
      <div class="wide"><button class="btn" type="submit">Guardar cupón</button></div>
    </form>
  </details>

  @php
    $filas = $cupones->map(function ($c) {
      $vig = now()->between($c->vigente_desde->startOfDay(), $c->vigente_hasta->endOfDay());
      $estado = !$c->activo ? '<span class="tag bad">Apagado</span>' : ($vig ? '<span class="tag ok">Vigente</span>' : '<span class="tag warn">Fuera de fecha</span>');
      $valor = $c->tipo === 'PORCENTAJE' ? rtrim(rtrim(number_format($c->valor, 2, '.', ''), '0'), '.').'%' : '$'.number_format($c->valor, 0, ',', '.');
      $btn = '<form method="POST" action="'.route('admin.cupones.toggle', $c).'">'.csrf_field().method_field('PATCH').'<button class="btn btn-soft mini" type="submit">'.($c->activo ? 'Apagar' : 'Encender').'</button></form>';
      return ['<strong>'.e($c->codigo).'</strong>', e($c->descripcion), $valor, $c->vigente_desde->format('d/m').' – '.$c->vigente_hasta->format('d/m/Y'), $estado, $btn];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['Código', 'Descripción', 'Valor', 'Vigencia', 'Estado', ''], 'filas' => $filas, 'vacio' => 'Aún no hay cupones.'])
@endsection
