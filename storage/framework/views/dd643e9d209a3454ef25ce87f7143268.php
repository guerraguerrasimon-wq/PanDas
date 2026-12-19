<dialog class="modal reserva-dialog" id="modal-reserva" aria-labelledby="reserva-title">
  <div class="reserva-modal-box">
    <div class="modal-head">
      <div>
        <h2 id="reserva-title">Reservar mesa</h2>
        <p class="page-sub">Elige una fecha y consulta los horarios disponibles.</p>
      </div>
      <button class="circle soft" type="button" data-modal-close aria-label="Cerrar ventana de reservación">
        <?php echo $__env->make('components.Icono', ['n' => 'x'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </button>
    </div>
    <form action="<?php echo e(route('reservations.store')); ?>" method="POST" class="reserva-form" data-availability-url="<?php echo e(route('reservations.availability')); ?>">
      <?php echo csrf_field(); ?>
      <div class="two">
        <div class="field">
          <label for="r-fecha">Día</label>
          <input class="input" id="r-fecha" type="date" name="fecha" min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(old('fecha', now()->toDateString())); ?>" required autofocus>
        </div>
        <div class="field">
          <label for="r-personas">Personas</label>
          <input class="input" id="r-personas" type="number" name="personas" min="1" max="12" value="<?php echo e(old('personas', 2)); ?>" required>
        </div>
      </div>
      <div class="field">
        <label for="r-hora">Horario disponible</label>
        <select class="input" id="r-hora" name="hora" required disabled data-reservation-time data-selected-time="<?php echo e(old('hora')); ?>">
          <option value="">Consultando disponibilidad…</option>
        </select>
        <p class="reserva-availability" role="status" aria-live="polite" data-reservation-status>
          Consultando disponibilidad…
        </p>
      </div>
      <div class="field">
        <label for="r-notas">Notas (opcional)</label>
        <textarea class="input" id="r-notas" name="notas" maxlength="255" placeholder="Cumpleaños, silla para bebé…"><?php echo e(old('notas')); ?></textarea>
      </div>
      <button class="btn btn-block" type="submit">Solicitar reservación</button>
    </form>
  </div>
</dialog>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\components\ModalReservacion.blade.php ENDPATH**/ ?>