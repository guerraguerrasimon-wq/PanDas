

<?php $__env->startSection('title', 'Mesas'); ?>
<?php $__env->startSection('subtitle', 'Las mesas del local y cuáles están disponibles.'); ?>
<?php $__env->startSection('page', 'mesas'); ?>

<?php $__env->startSection('content'); ?>
  <details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Nueva mesa</summary>
    <form class="body" action="<?php echo e(route('admin.mesas.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="field"><label>Nombre</label><input class="input" name="nombre" placeholder="Mesa 1" required maxlength="40"></div>
      <div class="field"><label>Capacidad</label><input class="input" type="number" name="capacidad" min="1" max="20" value="4" required></div>
      <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Guardar mesa</button></div>
    </form>
  </details>

  <?php
    $filas = $mesas->map(function ($m) {
      $est = ['LIBRE' => 'ok', 'OCUPADA' => 'warn', 'INACTIVA' => 'bad'];
      $btns = '';
      foreach (['LIBRE' => 'Libre', 'OCUPADA' => 'Ocupada', 'INACTIVA' => 'Inactiva'] as $k => $l) {
        if ($m->estado !== $k) { $btns .= '<form method="POST" action="'.route('admin.mesas.estado', $m->id).'">'.csrf_field().method_field('PATCH').'<input type="hidden" name="estado" value="'.$k.'"><button class="btn btn-soft mini" type="submit">'.$l.'</button></form>'; }
      }
      return [e($m->nombre), $m->capacidad.' personas', '<span class="tag '.$est[$m->estado].'">'.ucfirst(strtolower($m->estado)).'</span>', '<div class="t-actions">'.$btns.'</div>'];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Mesa', 'Capacidad', 'Estado', 'Cambiar a'], 'filas' => $filas, 'vacio' => 'Aún no hay mesas.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\MesasAdministrador.blade.php ENDPATH**/ ?>