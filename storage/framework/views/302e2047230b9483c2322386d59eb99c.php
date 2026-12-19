

<?php $__env->startSection('title', 'Mesas'); ?>
<?php $__env->startSection('subtitle', 'Las mesas del local y cuáles están disponibles.'); ?>
<?php $__env->startSection('page', 'mesas'); ?>

<?php $__env->startSection('content'); ?>
  <?php if (! ($reservationsEnabled)): ?>
    <div class="empty" role="status"><h3>Gestión de mesas no disponible</h3>La estructura de reservas aún no está desplegada en esta base de datos.</div>
  <?php else: ?>
  <details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Nueva mesa</summary>
    <form class="body" action="<?php echo e(route('admin.mesas.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="field"><label>Nombre</label><input class="input" name="nombre" placeholder="Mesa 1" required maxlength="40"></div>
      <div class="field"><label>Capacidad</label><input class="input" type="number" name="capacidad" min="1" max="30" value="4" required></div>
      <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Guardar mesa</button></div>
    </form>
  </details>

  <?php
    $filas = $mesas->map(function ($m) {
      $active = (bool) $m->activa;
      $edit = '<details><summary>Editar</summary><form method="POST" action="'.route('admin.mesas.update', $m->id).'">'.csrf_field().method_field('PUT')
        .'<div class="field"><label>Nombre</label><input class="input" name="nombre" value="'.e($m->nombre).'" maxlength="40" required></div>'
        .'<div class="field"><label>Capacidad</label><input class="input" type="number" name="capacidad" value="'.$m->capacidad.'" min="1" max="30" required></div>'
        .'<button class="btn mini" type="submit">Guardar cambios</button></form></details>';
      $button = '<form method="POST" action="'.route('admin.mesas.estado', $m->id).'">'.csrf_field().method_field('PATCH')
        .'<input type="hidden" name="activa" value="'.($active ? '0' : '1').'">'
        .'<button class="btn btn-soft mini" type="submit">'.($active ? 'Desactivar' : 'Activar').'</button></form>';
      return [
        e($m->nombre),
        $m->capacidad.' personas',
        '<span class="tag '.($active ? 'ok' : 'bad').'">'.($active ? 'Activa' : 'Inactiva').'</span>',
        '<div class="t-actions">'.$edit.$button.'</div>',
      ];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Mesa', 'Capacidad', 'Estado', 'Acciones'], 'filas' => $filas, 'vacio' => 'Aún no hay mesas.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\MesasAdministrador.blade.php ENDPATH**/ ?>