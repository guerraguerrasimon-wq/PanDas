@extends('layouts.LayoutAdministrador')

@section('title', 'Egresos')
@section('subtitle', 'Gastos del negocio. Las compras a proveedores se suman automáticamente.')
@section('page', 'egresos')

@section('content')
  <div class="stats" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat"><span>Gastos del mes</span><strong>{{ $gastosMes === null ? 'No disponible' : '$'.number_format($gastosMes, 0, ',', '.') }}</strong></div>
    <div class="stat"><span>Compras del mes</span><strong>{{ $comprasMes === null ? 'No disponible' : '$'.number_format($comprasMes, 0, ',', '.') }}</strong></div>
    <div class="stat"><span>Total egresos</span><strong>{{ $gastosMes === null || $comprasMes === null ? 'No disponible' : '$'.number_format($gastosMes + $comprasMes, 0, ',', '.') }}</strong></div>
  </div>

  <details class="card form-card">
    <summary>@include('components.Icono', ['n' => 'plus']) Registrar egreso</summary>
    <form class="body" action="{{ route('admin.egresos.store') }}" method="POST">
      @csrf
      <div class="field"><label>Concepto</label><input class="input" name="concepto" required maxlength="140"></div>
      <div class="field"><label>Categoría</label><select class="input" name="categoria">@foreach(['Nómina', 'Servicios', 'Arriendo', 'Mantenimiento', 'Impuestos', 'Otros'] as $c)<option>{{ $c }}</option>@endforeach</select></div>
      <div class="field"><label>Monto</label><input class="input" type="number" name="monto" min="1" step="50" required></div>
      <div class="field"><label>Fecha</label><input class="input" type="date" name="fecha" value="{{ now()->toDateString() }}" required></div>
      <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Guardar egreso</button></div>
    </form>
  </details>

  @include('admin.components.TablaAdmin', ['columnas' => ['Fecha', 'Concepto', 'Categoría', 'Monto', ''],
    'filas' => $egresos->map(fn ($e) => [$e->fecha->format('d/m/Y'), e($e->concepto), '<span class="tag">'.e($e->categoria).'</span>', '$'.number_format($e->monto, 0, ',', '.'),
      '<form method="POST" action="'.route('admin.egresos.destroy', $e).'" onsubmit="return confirm(\'¿Eliminar este egreso?\')">'.csrf_field().method_field('DELETE').'<button class="btn btn-danger mini" type="submit">Eliminar</button></form>'])->all(),
    'vacio' => 'Aún no hay egresos registrados.'])
@endsection
