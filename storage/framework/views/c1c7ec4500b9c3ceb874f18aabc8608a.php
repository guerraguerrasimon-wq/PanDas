

<?php $__env->startSection('title', 'Mis pedidos · DAS Panadería'); ?>
<?php $__env->startSection('page', 'orders'); ?>

<?php
  $estados = [
    'PENDIENTE' => ['Pendiente', 'warn'], 'PREPARANDO' => ['Preparando', 'info'], 'EN_CAMINO' => ['En camino', 'info'],
    'ENTREGADO' => ['Entregado', 'ok'], 'CANCELADO' => ['No entregado', 'bad'],
  ];
  $grupos = ['proceso' => ['En proceso', $enProceso], 'entregados' => ['Entregados', $entregados], 'no' => ['No entregados', $noEntregados]];
?>

<?php $__env->startSection('content'); ?>
  <a class="btn btn-soft" href="<?php echo e(route('account.show')); ?>" style="margin-bottom:14px">← Cuenta</a>
  <h1 class="page-title">Mis pedidos</h1>

  <div class="chips">
    <?php $__currentLoopData = $grupos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$label, $col]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <button class="chip <?php echo e($loop->first ? 'on' : ''); ?>" type="button" data-tab-btn="<?php echo e($key); ?>"><?php echo e($label); ?> (<?php echo e($col->count()); ?>)</button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <?php $__currentLoopData = $grupos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$label, $col]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="list" data-tab="<?php echo e($key); ?>" <?php if(!$loop->first): ?> hidden <?php endif; ?>>
      <?php $__empty_1 = true; $__currentLoopData = $col; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php $estado = $estados[$o->estado] ?? [ucfirst(strtolower($o->estado)), 'info']; ?>
        <details class="card">
          <summary style="display:flex;align-items:center;gap:12px;cursor:pointer;list-style:none;flex-wrap:wrap">
            <strong style="font-size:17px">Pedido #<?php echo e($o->id); ?></strong>
            <span class="tag <?php echo e($estado[1]); ?>"><?php echo e($estado[0]); ?></span>
            <span class="page-sub" style="margin:0 0 0 auto"><?php echo e($o->creado_en ? $o->creado_en->translatedFormat('j M, H:i') : 'Fecha no disponible'); ?> · <strong style="color:var(--ink)">$<?php echo e(number_format($o->total, 0, ',', '.')); ?></strong></span>
          </summary>
          <div style="margin-top:14px;display:grid;gap:8px">
            <?php if($o->pago): ?>
              <div class="page-sub" style="margin:0;font-size:13px">Pago: <?php echo e($o->pago->estado === 'PENDIENTE' ? 'Pendiente para la entrega' : $o->pago->estado); ?> · <?php echo e($o->pago->metodo === 'cash_on_delivery' ? 'Pago al recibir' : $o->pago->metodo); ?></div>
            <?php endif; ?>
            <?php $__currentLoopData = $o->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $it): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div style="display:flex;justify-content:space-between;font-size:14px"><span><?php echo e($it->cantidad); ?> × <?php echo e($it->product->nombre ?? 'Producto'); ?></span><span>$<?php echo e(number_format($it->cantidad * $it->precio_unitario, 0, ',', '.')); ?></span></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php if($o->direccion_entrega): ?><div class="page-sub" style="margin:6px 0 0;font-size:13px">Entrega en <?php echo e($o->direccion_entrega); ?></div><?php endif; ?>
          </div>
        </details>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'receipt'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>Nada por aquí</h3>No tienes pedidos en esta lista.</div>
      <?php endif; ?>
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\PedidosCliente.blade.php ENDPATH**/ ?>