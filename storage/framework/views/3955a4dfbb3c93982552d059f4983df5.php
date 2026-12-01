
<?php
$horas = [];
  for ($m = 7 * 60 + 30; $m <= 19 * 60 + 30; $m += 30) { $horas[] = sprintf('%02d:%02d', intdiv($m, 60), $m % 60); }
?>
<div class="modal" id="modal-reserva" role="dialog" aria-modal="true" aria-labelledby="reserva-title">
<div class="modal-box">
    <div class="modal-head">
    <h2 id="reserva-title">Reservar mesa</h2>
    <button class="circle soft" type="button" data-close aria-label="Cerrar"><?php echo $__env->make('components.Icono', ['n' => 'x'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    </div>
    <form action="<?php echo e(route('reservations.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <div class="two">
        <div class="field"><label for="r-fecha">Día</label><input class="input" id="r-fecha" type="date" name="fecha" min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(now()->toDateString()); ?>" required></div>
        <div class="field"><label for="r-hora">Hora</label>
        <select class="input" id="r-hora" name="hora" required><?php $__currentLoopData = $horas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($h); ?>"><?php echo e($h); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    </div>
    <div class="field"><label for="r-personas">Personas</label><input class="input" id="r-personas" type="number" name="personas" min="1" max="12" value="2" required></div>
    <div class="field"><label for="r-notas">Notas (opcional)</label><textarea class="input" id="r-notas" name="notas" maxlength="255" placeholder="Cumpleaños, silla para bebé…"></textarea></div>
    <button class="btn btn-block" type="submit">Confirmar reserva</button>
    </form>
</div>
</div>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/ModalReservacion.blade.php ENDPATH**/ ?>