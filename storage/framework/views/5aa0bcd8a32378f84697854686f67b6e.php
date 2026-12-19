

<?php $__env->startSection('title', 'Reservaciones · DAS Panadería'); ?>
<?php $__env->startSection('page', 'reservations'); ?>

<?php $estados = [
  'PENDIENTE' => ['Pendiente de confirmación', 'warn'],
  'CONFIRMADA' => ['Confirmada', 'ok'],
  'RECHAZADA' => ['No disponible', 'bad'],
  'CANCELADA' => ['Cancelada', 'bad'],
  'COMPLETADA' => ['Completada', ''],
]; ?>

<?php $__env->startSection('content'); ?>
  <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
    <div><h1 class="page-title">Reservaciones</h1><p class="page-sub" style="margin:0">Tus mesas de hoy, mañana o cuando quieras.</p></div>
    <?php if($reservationsEnabled && $reservationTablesAvailable): ?>
      <button class="btn" type="button" data-modal-open="#modal-reserva"><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Nueva reservación</button>
    <?php endif; ?>
  </div>

  <?php if (! ($reservationsEnabled)): ?>
    <div class="empty" role="status"><h3>Reservaciones no disponibles</h3>La estructura de reservas aún no está desplegada en esta base de datos.</div>
  <?php endif; ?>
  <?php if($reservationsEnabled && ! $reservationTablesAvailable): ?>
    <div class="empty" role="status"><h3>Mesas en preparación</h3>Por el momento no hay mesas activas configuradas. Inténtalo más tarde.</div>
  <?php endif; ?>

  <?php if($reservationsEnabled): ?>
  <section class="section">
    <div class="section-head"><h2>Próximas</h2></div>
    <div class="list">
      <?php $__empty_1 = true; $__currentLoopData = $proximas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="row">
          <div class="thumb" style="background:var(--olive);color:#fff;flex-direction:column;line-height:1.1"><strong style="font-size:22px"><?php echo e($r->fecha->format('d')); ?></strong><span style="font-size:11px"><?php echo e($r->fecha->translatedFormat('M')); ?></span></div>
          <div class="info"><h3><?php echo e($r->fecha->isToday() ? 'Hoy' : ($r->fecha->isTomorrow() ? 'Mañana' : $r->fecha->translatedFormat('l'))); ?> · <?php echo e(substr($r->hora, 0, 5)); ?></h3>
            <span>Mesa <?php echo e($r->mesa->nombre); ?> · <?php echo e($r->personas); ?> personas@if($r->notas) · <?php echo e($r->notas); ?><?php endif; ?></span></div>
          <span class="tag <?php echo e($estados[$r->estado][1]); ?>"><?php echo e($estados[$r->estado][0]); ?></span>
          <?php if($r->canBeCancelled()): ?>
            <form action="<?php echo e(route('reservations.cancel', $r)); ?>" method="POST" onsubmit="return confirm('¿Cancelar esta reservación?')"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-danger mini" type="submit">Cancelar</button></form>
          <?php endif; ?>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'calendar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>No tienes reservaciones próximas</h3>Reserva una mesa y te esperamos con el horno encendido.<?php if($reservationTablesAvailable): ?><br><button class="btn" type="button" data-modal-open="#modal-reserva">Reservar mesa</button><?php endif; ?></div>
      <?php endif; ?>
    </div>
  </section>

  <?php if($anteriores->count()): ?>
    <section class="section">
      <div class="section-head"><h2>Historial</h2></div>
      <div class="list">
        <?php $__currentLoopData = $anteriores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="row">
            <div class="thumb"><?php echo $__env->make('components.Icono', ['n' => 'clock'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="info"><h3><?php echo e($r->fecha->translatedFormat('j \d\e F, Y')); ?> · <?php echo e(substr($r->hora, 0, 5)); ?></h3><span>Mesa <?php echo e($r->mesa->nombre); ?> · <?php echo e($r->personas); ?> personas</span></div>
            <span class="tag <?php echo e($estados[$r->estado][1]); ?>"><?php echo e($estados[$r->estado][0]); ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
  <?php endif; ?>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/client/pages/ReservacionesCliente.blade.php ENDPATH**/ ?>