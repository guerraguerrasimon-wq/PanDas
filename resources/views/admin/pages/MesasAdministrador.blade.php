@extends('layouts.LayoutAdministrador')

@section('title', 'Mesas')
@section('subtitle', 'Las mesas del local y cuáles están disponibles.')
@section('page', 'mesas')

@section('content')
  <details class="card form-card">
    <summary>@include('components.Icono', ['n' => 'plus']) Nueva mesa</summary>
    <form class="body" action="{{ route('admin.mesas.store') }}" method="POST">
      @csrf
      <div class="field"><label>Nombre</label><input class="input" name="nombre" placeholder="Mesa 1" required maxlength="40"></div>
      <div class="field"><label>Capacidad</label><input class="input" type="number" name="capacidad" min="1" max="20" value="4" required></div>
      <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Guardar mesa</button></div>
    </form>
  </details>

  @php
    $filas = $mesas->map(function ($m) {
      $est = ['LIBRE' => 'ok', 'OCUPADA' => 'warn', 'INACTIVA' => 'bad'];
      $btns = '';
      foreach (['LIBRE' => 'Libre', 'OCUPADA' => 'Ocupada', 'INACTIVA' => 'Inactiva'] as $k => $l) {
        if ($m->estado !== $k) { $btns .= '<form method="POST" action="'.route('admin.mesas.estado', $m->id).'">'.csrf_field().method_field('PATCH').'<input type="hidden" name="estado" value="'.$k.'"><button class="btn btn-soft mini" type="submit">'.$l.'</button></form>'; }
      }
      return [e($m->nombre), $m->capacidad.' personas', '<span class="tag '.$est[$m->estado].'">'.ucfirst(strtolower($m->estado)).'</span>', '<div class="t-actions">'.$btns.'</div>'];
    })->all();
  @endphp
  @include('admin.components.TablaAdmin', ['columnas' => ['Mesa', 'Capacidad', 'Estado', 'Cambiar a'], 'filas' => $filas, 'vacio' => 'Aún no hay mesas.'])
@endsection
