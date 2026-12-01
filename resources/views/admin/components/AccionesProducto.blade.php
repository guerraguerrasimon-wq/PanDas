<div class="t-actions">
    <details>
        <summary>Editar</summary>
        <form method="POST" action="{{ route('admin.productos.update', $p->id) }}">
            @csrf
            @method('PUT')
            <div class="field"><label>Nombre</label><input class="input" name="nombre" value="{{ $p->nombre }}" maxlength="120" required></div>
            <div class="field"><label>Categoría</label><select class="input" name="categoria_id" required>@foreach($categorias as $c)<option value="{{ $c->id }}" @selected($c->id == $p->categoria_id)>{{ $c->nombre }}</option>@endforeach</select></div>
            <div class="field"><label>Unidad</label><select class="input" name="unidad_id" required>@foreach($unidades as $u)<option value="{{ $u->id }}" @selected($u->id == $p->unidad_id)>{{ $u->nombre }}</option>@endforeach</select></div>
            <div class="field"><label>Precio</label><input class="input" type="number" name="precio_venta" min="0" step="0.01" value="{{ $p->precio_venta }}" required></div>
            <div class="field"><label>Stock</label><input class="input" type="number" name="stock_actual" min="0" step="0.001" value="{{ $p->stock_actual }}"></div>
            <div class="field"><label>Stock mínimo</label><input class="input" type="number" name="stock_minimo" min="0" step="0.001" value="{{ $p->stock_minimo }}"></div>
            <div class="field"><label>Descripción</label><input class="input" name="descripcion" maxlength="255" value="{{ $p->descripcion }}"></div>
            <div class="field"><label>Imagen</label><input class="input" name="imagen" maxlength="255" value="{{ $p->imagen }}"></div>
            <div class="field"><label>Código de barras</label><input class="input" name="codigo_barras" maxlength="50" value="{{ $p->codigo_barras }}"></div>
            <div class="field"><label>Origen</label><select class="input" name="origen"><option value="ELABORADO" @selected($p->origen === 'ELABORADO')>Elaborado</option><option value="REVENTA" @selected($p->origen === 'REVENTA')>Reventa</option></select></div>
            <div class="field"><label>Proveedor</label><select class="input" name="proveedor_id"><option value="">Sin proveedor</option>@foreach($proveedores as $prov)<option value="{{ $prov->id }}" @selected($prov->id == $p->proveedor_id)>{{ $prov->nombre }}</option>@endforeach</select></div>
            <div class="field"><label>Disponible</label><select class="input" name="disponible"><option value="1" @selected($p->disponible)>Sí</option><option value="0" @selected(! $p->disponible)>No</option></select></div>
            <div class="field"><label>Activo</label><select class="input" name="activo"><option value="1" @selected($p->activo)>Sí</option><option value="0" @selected(! $p->activo)>No</option></select></div>
            <button class="btn btn-soft mini" type="submit">Guardar cambios</button>
        </form>
    </details>
    <form method="POST" action="{{ route('admin.productos.toggle', $p->id) }}">
        @csrf
        @method('PATCH')
        <button class="btn btn-soft mini" type="submit">{{ $p->disponible ? 'Ocultar' : 'Mostrar' }}</button>
    </form>
    <form method="POST" action="{{ route('admin.productos.destroy', $p->id) }}" onsubmit="return confirm('¿Eliminar este producto?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-soft mini" type="submit">Eliminar</button>
    </form>
</div>
