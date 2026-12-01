<div class="t-actions">
    <details>
        <summary>Editar</summary>
        <form method="POST" action="<?php echo e(route('admin.productos.update', $p->id)); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="field"><label>Nombre</label><input class="input" name="nombre" value="<?php echo e($p->nombre); ?>" maxlength="120" required></div>
            <div class="field"><label>Categoría</label><select class="input" name="categoria_id" required><?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if($c->id == $p->categoria_id): echo 'selected'; endif; ?>><?php echo e($c->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="field"><label>Unidad</label><select class="input" name="unidad_id" required><?php $__currentLoopData = $unidades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($u->id); ?>" <?php if($u->id == $p->unidad_id): echo 'selected'; endif; ?>><?php echo e($u->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="field"><label>Precio</label><input class="input" type="number" name="precio_venta" min="0" step="0.01" value="<?php echo e($p->precio_venta); ?>" required></div>
            <div class="field"><label>Stock</label><input class="input" type="number" name="stock_actual" min="0" step="0.001" value="<?php echo e($p->stock_actual); ?>"></div>
            <div class="field"><label>Stock mínimo</label><input class="input" type="number" name="stock_minimo" min="0" step="0.001" value="<?php echo e($p->stock_minimo); ?>"></div>
            <div class="field"><label>Descripción</label><input class="input" name="descripcion" maxlength="255" value="<?php echo e($p->descripcion); ?>"></div>
            <div class="field"><label>Imagen</label><input class="input" name="imagen" maxlength="255" value="<?php echo e($p->imagen); ?>"></div>
            <div class="field"><label>Código de barras</label><input class="input" name="codigo_barras" maxlength="50" value="<?php echo e($p->codigo_barras); ?>"></div>
            <div class="field"><label>Origen</label><select class="input" name="origen"><option value="ELABORADO" <?php if($p->origen === 'ELABORADO'): echo 'selected'; endif; ?>>Elaborado</option><option value="REVENTA" <?php if($p->origen === 'REVENTA'): echo 'selected'; endif; ?>>Reventa</option></select></div>
            <div class="field"><label>Proveedor</label><select class="input" name="proveedor_id"><option value="">Sin proveedor</option><?php $__currentLoopData = $proveedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($prov->id); ?>" <?php if($prov->id == $p->proveedor_id): echo 'selected'; endif; ?>><?php echo e($prov->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
            <div class="field"><label>Disponible</label><select class="input" name="disponible"><option value="1" <?php if($p->disponible): echo 'selected'; endif; ?>>Sí</option><option value="0" <?php if(! $p->disponible): echo 'selected'; endif; ?>>No</option></select></div>
            <div class="field"><label>Activo</label><select class="input" name="activo"><option value="1" <?php if($p->activo): echo 'selected'; endif; ?>>Sí</option><option value="0" <?php if(! $p->activo): echo 'selected'; endif; ?>>No</option></select></div>
            <button class="btn btn-soft mini" type="submit">Guardar cambios</button>
        </form>
    </details>
    <form method="POST" action="<?php echo e(route('admin.productos.toggle', $p->id)); ?>">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        <button class="btn btn-soft mini" type="submit"><?php echo e($p->disponible ? 'Ocultar' : 'Mostrar'); ?></button>
    </form>
    <form method="POST" action="<?php echo e(route('admin.productos.destroy', $p->id)); ?>" onsubmit="return confirm('¿Eliminar este producto?')">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button class="btn btn-soft mini" type="submit">Eliminar</button>
    </form>
</div>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\components\AccionesProducto.blade.php ENDPATH**/ ?>