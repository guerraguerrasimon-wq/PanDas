

<?php $__env->startSection('title', 'Billetera · DAS Panadería'); ?>
<?php $__env->startSection('page', 'wallet'); ?>

<?php $__env->startSection('content'); ?>
  <div class="section-head">
    <div><span class="kicker">Pagos</span><h1 class="page-title">Tu billetera</h1></div>
    <a class="btn btn-soft mini" href="<?php echo e(route('account.show')); ?>">Volver a mi cuenta</a>
  </div>
  <p class="page-sub">Consulta únicamente métodos tokenizados y operaciones registradas en PANIA. No existe un saldo almacenado.</p>

  <section class="section" aria-labelledby="wallet-methods">
    <div class="section-head"><h2 id="wallet-methods">Métodos guardados</h2></div>
    <div class="wallet-methods">
      <?php $__empty_1 = true; $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="wallet-method card">
          <span class="circle soft"><?php echo $__env->make('components.Icono', ['n' => 'card'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
          <div class="info">
            <h3><?php echo e($method->marca); ?> ···· <?php echo e($method->ultimos4); ?></h3>
            <p><?php echo e($method->proveedor); ?><?php if($method->principal): ?> · Principal <?php endif; ?>
              <?php if($method->mes_vencimiento && $method->ano_vencimiento): ?>
                · Vence <?php echo e(sprintf('%02d/%04d', $method->mes_vencimiento, $method->ano_vencimiento)); ?>

              <?php endif; ?>
            </p>
          </div>
          <?php if($paymentGatewayConfigured): ?>
            <form action="<?php echo e(route('account.cards.destroy', $method)); ?>" method="POST">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="btn btn-soft mini" type="submit">Eliminar</button>
            </form>
          <?php endif; ?>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty"><h3>No tienes métodos de pago guardados</h3>Los métodos solo se guardarán cuando se habilite una pasarela segura.</div>
      <?php endif; ?>
    </div>
    <?php if($paymentGatewayConfigured): ?>
      <form class="wallet-setup" action="<?php echo e(route('account.cards.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button class="btn" type="submit">Agregar método de pago seguro</button>
      </form>
    <?php else: ?>
      <p class="wallet-notice" role="status">Pasarela no configurada. No introduzcas números de tarjeta ni CVV en PANIA.</p>
    <?php endif; ?>
  </section>

  <section class="section" aria-labelledby="wallet-history">
    <div class="section-head"><h2 id="wallet-history">Historial de pagos</h2></div>
    <div class="wallet-history">
      <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
          $paymentStates = [
            'PENDIENTE' => 'Pendiente',
            'PROCESANDO' => 'Procesando',
            'APROBADO' => 'Aprobado',
            'RECHAZADO' => 'Rechazado',
            'CANCELADO' => 'Cancelado',
            'REEMBOLSADO' => 'Reembolsado',
          ];
          $methodLabels = ['cash_on_delivery' => 'Pago al recibir'];
        ?>
        <article class="wallet-payment card">
          <span class="circle soft"><?php echo $__env->make('components.Icono', ['n' => 'receipt'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
          <div class="info">
            <h3>Pedido #<?php echo e($payment->pedido_id); ?></h3>
            <p><?php echo e(\Illuminate\Support\Carbon::parse($payment->creado_en)->format('d/m/Y H:i')); ?>

              · <?php echo e($methodLabels[$payment->metodo] ?? $payment->metodo); ?>

              · <?php echo e($paymentStates[$payment->estado] ?? $payment->estado); ?>

            </p>
            <?php if($payment->referencia_proveedor): ?>
              <small>Referencia: <?php echo e($payment->referencia_proveedor); ?></small>
            <?php endif; ?>
          </div>
          <strong><?php echo e($payment->moneda); ?> <?php echo e(number_format($payment->monto, 2, ',', '.')); ?></strong>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty"><h3>Aún no hay operaciones</h3>El historial aparecerá cuando PANIA registre pagos reales.</div>
      <?php endif; ?>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\BilleteraCliente.blade.php ENDPATH**/ ?>