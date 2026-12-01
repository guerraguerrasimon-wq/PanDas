@extends('layouts.LayoutAdministrador')

@section('title', 'Inventario')
@section('subtitle', 'Existencias de productos y materias primas. Cada ajuste queda registrado como movimiento.')
@section('page', 'inventario')

@section('content')
  <details class="card form-card">
    <summary>@include('components.Icono', ['n' => 'plus']) Registrar ajuste</summary>
    <form class="body" action="{{ route('admin.inventario.ajuste') }}" method="POST">
      @csrf
      <div class="field"><label>Ítem</label>
        <select class="input" name="item" required>
          <optgroup label="Productos">@foreach($productos as $p)<option value="P-{{ $p->id }}">{{ $p->nombre }}</option>@endforeach</optgroup>
          <optgroup label="Materias primas">@foreach($materias as $m)<option value="M-{{ $m->id }}">{{ $m->nombre }}</option>@endforeach</optgroup>
        </select></div>
      <div class="field"><label>Movimiento</label><select class="input" name="tipo"><option value="ENTRADA">Entrada</option><option value="SALIDA">Salida</option></select></div>
      <div class="field"><label>Cantidad</label><input class="input" type="number" name="cantidad" min="0.001" step="0.001" required></div>
      <div class="field wide"><label>Motivo (opcional)</label><input class="input" name="observaciones" maxlength="255" placeholder="Conteo físico, merma, etc."></div>
      <div class="wide"><button class="btn" type="submit">Registrar</button></div>
    </form>
  </details>

  @php
    $filas = $existencias->map(function ($e) {
      $bajo = $e->stock_minimo > 0 && $e->stock_actual <= $e->stock_minimo;
      $n = fn ($v) => rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
      return [e($e->nombre), $e->tipo_item === 'PRODUCTO' ? 'Producto' : 'Materia prima', $n($e->stock_actual).' '.e($e->unidad), $n($e->stock_minimo), $bajo ? '<span class="tag warn">Stock bajo</span>' : '<span class="tag ok">En orden</span>'];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['Ítem', 'Tipo', 'Existencias', 'Mínimo', 'Estado'], 'filas' => $filas])
@endsection
