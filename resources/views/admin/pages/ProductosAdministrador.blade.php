@extends('layouts.LayoutAdministrador')

@section('title', 'Productos')
@section('subtitle', 'Lo que se vende en la tienda y en la web.')
@section('page', 'productos')

@section('content')
<details class="card form-card">
    <summary>@include('components.Icono', ['n' => 'plus']) Nuevo producto</summary>
    <form class="body" action="{{ route('admin.productos.store') }}" method="POST">
    @csrf
    <div class="field"><label>Nombre</label><input class="input" name="nombre" required maxlength="120"></div>
    <div class="field"><label>Categoría</label><select class="input" name="categoria_id" required>@foreach($categorias as $c)<option value="{{ $c->id }}">{{ $c->nombre }}</option>@endforeach</select></div>
    <div class="field"><label>Unidad</label><select class="input" name="unidad_id" required>@foreach($unidades as $u)<option value="{{ $u->id }}">{{ $u->nombre }}</option>@endforeach</select></div>
    <div class="field"><label>Precio de venta</label><input class="input" type="number" name="precio_venta" min="0" step="0.01" required></div>
    <div class="field"><label>Stock inicial</label><input class="input" type="number" name="stock_actual" min="0" step="0.001" value="0"></div>
    <div class="field"><label>Stock mínimo</label><input class="input" type="number" name="stock_minimo" min="0" step="0.001" value="5"></div>
    <div class="field wide"><label>Descripción</label><input class="input" name="descripcion" maxlength="255"></div>
    <div class="field wide"><label>Imagen (ruta dentro de public/, opcional)</label><input class="input" name="imagen" placeholder="assets/images/products/pan-blandito.jpg" maxlength="255"></div>
    <div class="field"><label>Código de barras</label><input class="input" name="codigo_barras" maxlength="50"></div>
    <div class="field"><label>Origen</label><select class="input" name="origen"><option value="ELABORADO">Elaborado</option><option value="REVENTA">Reventa</option></select></div>
    <div class="field"><label>Proveedor (opcional)</label><select class="input" name="proveedor_id"><option value="">Sin proveedor</option>@foreach($proveedores as $prov)<option value="{{ $prov->id }}">{{ $prov->nombre }}</option>@endforeach</select></div>
    <div class="field"><label>Disponible</label><select class="input" name="disponible"><option value="1">Sí</option><option value="0">No</option></select></div>
    <div class="field"><label>Activo</label><select class="input" name="activo"><option value="1">Sí</option><option value="0">No</option></select></div>
    <div class="wide"><button class="btn" type="submit">Guardar producto</button></div>
    </form>
</details>

@if(session('status'))<p role="status">{{ session('status') }}</p>@endif
@if($errors->has('producto'))<p role="alert">{{ $errors->first('producto') }}</p>@endif

@php
    $filas = $productos->map(function ($p) use ($categorias, $unidades, $proveedores) {
    $estado = $p->activo && $p->disponible ? '<span class="tag ok">Disponible</span>' : '<span class="tag bad">Oculto</span>';
    $accion = view('admin.components.AccionesProducto', compact('p', 'categorias', 'unidades', 'proveedores'))->render();
    $thumb = $p->imagen_url
        ? '<img src="'.e($p->imagen_url).'" alt="'.e($p->nombre).'" loading="lazy" onerror="this.style.display=\'none\'" style="width:44px;height:44px;border-radius:10px;object-fit:cover;flex:none;background:#e4e8da">'
        : '<span style="display:inline-grid;place-items:center;width:44px;height:44px;border-radius:10px;background:#e4e8da;color:#55663a;font-size:12px;font-weight:700;flex:none">PAN</span>';
    $celda = '<div style="display:flex;align-items:center;gap:10px">'.$thumb.'<span>'.e($p->nombre).'</span></div>';
    return [$celda, e(optional($p->categoria)->nombre), '$'.number_format($p->precio_venta, 0, ',', '.'), rtrim(rtrim(number_format($p->stock_actual, 3, '.', ''), '0'), '.'), $estado, $accion];
    })->all();
@endphp
@include('admin.components.TablaAdmin', ['columnas' => ['Producto', 'Categoría', 'Precio', 'Stock', 'Estado', ''], 'filas' => $filas, 'vacio' => 'Aún no hay productos.'])
@if(method_exists($productos, 'links'))
  {{ $productos->links() }}
@endif
@endsection
