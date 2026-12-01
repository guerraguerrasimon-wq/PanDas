
<div class="table-wrap">
  <table class="t">
    <thead><tr><?php $__currentLoopData = $columnas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($c); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $filas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fila): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><?php $__currentLoopData = $fila; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $celda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo $celda; ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e(count($columnas)); ?>" style="text-align:center;color:var(--muted);padding:30px"><?php echo e($vacio ?? 'Aún no hay registros.'); ?></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\components\TablaAdmin.blade.php ENDPATH**/ ?>