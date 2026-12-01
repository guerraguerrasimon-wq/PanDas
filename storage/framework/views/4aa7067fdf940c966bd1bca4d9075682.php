
<div class="toasts" role="status" aria-live="polite">
<?php if(session('ok')): ?><div class="toast"><?php echo e(session('ok')); ?></div><?php endif; ?>
<?php if(session('error')): ?><div class="toast error"><?php echo e(session('error')); ?></div><?php endif; ?>
<?php if($errors->any()): ?><div class="toast error"><?php echo e($errors->first()); ?></div><?php endif; ?>
</div>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/Notificacion.blade.php ENDPATH**/ ?>