

<?php $__env->startSection('title', 'Reservaciones'); ?>
<?php $__env->startSection('subtitle', 'Confirma o cancela las reservas de los clientes y asígnales mesa.'); ?>
<?php $__env->startSection('page', 'reservaciones'); ?>

<?php $__env->startSection('content'); ?>
  <?php if (! ($reservationsEnabled)): ?>
    <div class="empty" role="status"><h3>Reservaciones no disponibles</h3>La estructura de reservas aún no está desplegada en esta base de datos.</div>
  <?php else: ?>
  <?php
    $tags = ['PENDIENTE' => 'warn', 'CONFIRMADA' => 'ok', 'RECHAZADA' => 'bad', 'CANCELADA' => 'bad', 'COMPLETADA' => ''];
    $filas = $reservas->map(function ($r) use ($mesas, $tags) {
      $opts = '<option value="">Sin mesa</option>';
      foreach ($mesas as $m) { $opts .= '<option value="'.$m->id.'"'.($r->mesa_id == $m->id ? ' selected' : '').'>'.e($m->nombre).' ('.$m->capacidad.')</option>'; }
      $estados = '';
      $allowed = $r->estado === 'PENDIENTE'
        ? ['PENDIENTE', 'CONFIRMADA', 'RECHAZADA', 'CANCELADA']
        : ($r->estado === 'CONFIRMADA' ? ['CONFIRMADA', 'COMPLETADA', 'CANCELADA'] : [$r->estado]);
      foreach ($allowed as $s) { $estados .= '<option'.($r->estado === $s ? ' selected' : '').'>'.$s.'</option>'; }
      $form = '<form class="t-actions" method="POST" action="'.route('admin.reservaciones.actualizar', $r->id).'">'.csrf_field().method_field('PATCH')
            .'<select class="input" name="mesa_id" style="padding:8px 12px;width:auto">'.$opts.'</select>'
            .'<select class="input" name="estado" style="padding:8px 12px;width:auto">'.$estados.'</select><button class="btn mini" type="submit">Guardar</button></form>';
      return [
        $r->fecha->translatedFormat('D j M').' · '.substr($r->hora, 0, 5),
        e($r->user->name),
        e($r->mesa->nombre),
        $r->personas,
        '<span class="tag '.($tags[$r->estado] ?? '').'">'.$r->estado.'</span>',
        $form,
      ];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Cuándo', 'Cliente', 'Mesa', 'Personas', 'Estado', 'Gestionar'], 'filas' => $filas, 'vacio' => 'No hay reservaciones.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\ReservacionesAdministrador.blade.php ENDPATH**/ ?>