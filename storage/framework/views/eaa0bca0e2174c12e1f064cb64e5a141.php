

<?php $__env->startSection('title', 'Productos'); ?>
<?php $__env->startSection('subtitle', 'Lo que se vende en la tienda y en la web.'); ?>
<?php $__env->startSection('page', 'productos'); ?>

<?php $__env->startSection('content'); ?>
<details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Nuevo producto</summary>
    <form class="body" action="<?php echo e(route('admin.productos.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="field"><label>Nombre</label><input class="input" name="nombre" required maxlength="120"></div>
    <div class="field"><label>Categoría</label><select class="input" name="categoria_id" required><?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>"><?php echo e($c->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label>Unidad</label><select class="input" name="unidad_id" required><?php $__currentLoopData = $unidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($u->id); ?>"><?php echo e($u->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label>Precio de venta</label><input class="input" type="number" name="precio_venta" min="0" step="0.01" required></div>
    <div class="field"><label>Stock inicial</label><input class="input" type="number" name="stock_actual" min="0" step="0.001" value="0"></div>
    <div class="field"><label>Stock mínimo</label><input class="input" type="number" name="stock_minimo" min="0" step="0.001" value="5"></div>
    <div class="field wide"><label>Descripción</label><input class="input" name="descripcion" maxlength="255"></div>
    <div class="field wide"><label>Imagen (ruta dentro de public/, opcional)</label><input class="input" name="imagen" placeholder="assets/images/products/pan-blandito.jpg" maxlength="255"></div>
    <div class="field"><label>Código de barras</label><input class="input" name="codigo_barras" maxlength="50"></div>
    <div class="field"><label>Origen</label><select class="input" name="origen"><option value="ELABORADO">Elaborado</option><option value="REVENTA">Reventa</option></select></div>
    <div class="field"><label>Proveedor (opcional)</label><select class="input" name="proveedor_id"><option value="">Sin proveedor</option><?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($prov->id); ?>"><?php echo e($prov->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label>Disponible</label><select class="input" name="disponible"><option value="1">Sí</option><option value="0">No</option></select></div>
    <div class="field"><label>Activo</label><select class="input" name="activo"><option value="1">Sí</option><option value="0">No</option></select></div>
    <div class="wide"><button class="btn" type="submit">Guardar producto</button></div>
    </form>
</details>

<?php if(session('status')): ?><p role="status"><?php echo e(session('status')); ?></p><?php endif; ?>
<?php if($errors->has('producto')): ?><p role="alert"><?php echo e($errors->first('producto')); ?></p><?php endif; ?>

<?php
    $filas = $productos->map(function ($p) use ($categorias, $unidades, $proveedores) {
    $estado = $p->activo && $p->disponible ? '<span class="tag ok">Disponible</span>' : '<span class="tag bad">Oculto</span>';
    $accion = view('admin.components.AccionesProducto', compact('p', 'categorias', 'unidades', 'proveedores'))->render();
    $thumb = $p->imagen_url
        ? '<img src="'.e($p->imagen_url).'" alt="'.e($p->nombre).'" loading="lazy" onerror="this.style.display=\'none\'" style="width:44px;height:44px;border-radius:10px;object-fit:cover;flex:none;background:#e4e8da">'
        : '<span style="display:inline-grid;place-items:center;width:44px;height:44px;border-radius:10px;background:#e4e8da;color:#55663a;font-size:12px;font-weight:700;flex:none">PAN</span>';
    $celda = '<div style="display:flex;align-items:center;gap:10px">'.$thumb.'<span>'.e($p->nombre).'</span></div>';
    return [$celda, e(optional($p->categoria)->nombre), '$'.number_format($p->precio_venta, 0, ',', '.'), rtrim(rtrim(number_format($p->stock_actual, 3, '.', ''), '0'), '.'), $estado, $accion];
    })->all();
?>
<?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Producto', 'Categoría', 'Precio', 'Stock', 'Estado', ''], 'filas' => $filas, 'vacio' => 'Aún no hay productos.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if(method_exists($productos, 'links')): ?>
  <?php echo e($productos->links()); ?>

<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/admin/pages/ProductosAdministrador.blade.php ENDPATH**/ ?>