

<?php $__env->startSection('title', 'Ofertas · DAS Panadería'); ?>
<?php $__env->startSection('page', 'offers'); ?>

<?php
  $texto = fn ($c) => $c->tipo === 'PORCENTAJE' ? rtrim(rtrim(number_format($c->valor, 2, '.', ''), '0'), '.').'% de descuento' : '$'.number_format($c->valor, 0, ',', '.').' de descuento';
?>

<?php $__env->startSection('content'); ?>
  <h1 class="page-title">Ofertas</h1>
  <p class="page-sub">Cupones y promociones para ti. Copia el código y úsalo al pedir.</p>

  <section>
    <div class="section-head"><h2>Cupones activos</h2></div>
    <div class="bento" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr))">
      <?php $__empty_1 = true; $__currentLoopData = $activos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card <?php echo e($loop->first ? 'olive' : ''); ?>" style="display:grid;gap:10px">
          <span class="tag glass" style="width:fit-content"><?php echo e($texto($c)); ?></span>
          <h3 style="font-size:22px"><?php echo e($c->descripcion); ?></h3>
          <span style="opacity:.75;font-size:13px">Hasta el <?php echo e($c->vigente_hasta->translatedFormat('j \d\e F')); ?></span>
          <button class="btn <?php echo e($loop->first ? 'btn-white' : 'btn-soft'); ?>" type="button" data-copy="<?php echo e($c->codigo); ?>" aria-label="Copiar código <?php echo e($c->codigo); ?>"><?php echo e($c->codigo); ?></button>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty" style="grid-column:1/-1"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'ticket'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>No hay cupones por ahora</h3>Vuelve pronto: siempre hay algo rico por llegar.</div>
      <?php endif; ?>
    </div>
  </section>

  <?php if($proximos->count()): ?>
    <section class="section">
      <div class="section-head"><h2>Próximamente</h2></div>
      <div class="list">
        <?php $__currentLoopData = $proximos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="row"><div class="thumb" style="background:var(--sand)"><?php echo $__env->make('components.Icono', ['n' => 'calendar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="info"><h3><?php echo e($c->descripcion); ?></h3><span><?php echo e($texto($c)); ?> · desde el <?php echo e($c->vigente_desde->translatedFormat('j \d\e F')); ?></span></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\OfertasCliente.blade.php ENDPATH**/ ?>