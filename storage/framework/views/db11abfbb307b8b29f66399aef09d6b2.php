

<?php $__env->startSection('title', 'Carrito · DAS Panadería'); ?>
<?php $__env->startSection('page', 'cart'); ?>

<?php $__env->startSection('content'); ?>
<h1 class="page-title">Tu carrito</h1>
<p class="page-sub">Revisa tu pedido y elige dónde recibirlo.</p>

<div class="list">
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php $p = $item->product; ?>
    <div class="row">
        <div class="thumb"><?php echo $__env->make('components.ImagenProducto', ['product' => $p], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <div class="info"><h3><?php echo e($p->nombre); ?></h3><span>$<?php echo e(number_format($p->precio_venta, 0, ',', '.')); ?> c/u</span></div>
        <form action="<?php echo e(route('cart.update', $item)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <input class="input" style="width:76px;padding:10px 12px;text-align:center" type="number" name="cantidad" min="1" max="<?php echo e(max(1, (int) $p->stock_actual)); ?>" value="<?php echo e($item->cantidad); ?>" onchange="this.form.submit()" aria-label="Cantidad de <?php echo e($p->nombre); ?>">
        </form>
        <strong style="min-width:84px;text-align:right">$<?php echo e(number_format($item->cantidad * $p->precio_venta, 0, ',', '.')); ?></strong>
        <form action="<?php echo e(route('cart.remove', $item)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button class="circle soft" type="submit" aria-label="Quitar <?php echo e($p->nombre); ?>"><?php echo $__env->make('components.Icono', ['n' => 'x'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></form>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="empty"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'bag'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>Tu carrito está vacío</h3>Agrega algo rico del catálogo.<br><a class="btn" href="<?php echo e(route('catalog.index')); ?>">Explorar catálogo</a></div>
    <?php endif; ?>
</div>

<?php if($items->count()): ?>
    <form class="card" style="margin-top:18px" action="<?php echo e(route('cart.checkout')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="checkout_key" value="<?php echo e($checkoutKey); ?>">
      <input type="hidden" name="metodo_pago" value="cash_on_delivery">
      <div class="field">
        <label for="<?php echo e($direcciones->isEmpty() ? 'direccion_texto' : 'direccion_id'); ?>">Dirección de entrega</label>
        <?php if($direcciones->isEmpty()): ?>
          <input class="input" id="direccion_texto" name="direccion_texto" placeholder="Escribe la dirección de entrega" required maxlength="255">
          <span class="page-sub" style="margin:0;font-size:12px">Puedes guardar direcciones desde tu cuenta.</span>
        <?php else: ?>
          <select class="input" id="direccion_id" name="direccion_id" required>
            <?php $__currentLoopData = $direcciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->id); ?>" <?php if($d->principal): echo 'selected'; endif; ?>><?php echo e($d->alias); ?> · <?php echo e($d->direccion); ?>, <?php echo e($d->ciudad); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        <?php endif; ?>
      </div>
      <div class="field">
        <label>Método de pago disponible</label>
        <div class="checkout-payment" role="status">
          <span class="row-ico"><?php echo $__env->make('components.Icono', ['n' => 'cash'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
          <span><strong>Pago al recibir</strong><small>El pedido se registrará pendiente; no se realizará un cobro en línea.</small></span>
        </div>
      </div>
      <div class="total card dark" style="display:flex;justify-content:space-between;align-items:center;border-radius:var(--r-lg);margin-top:6px">
        <div><span style="opacity:.7;font-size:13px">Total</span><br><strong style="font-size:28px">$<?php echo e(number_format($total, 0, ',', '.')); ?></strong></div>
        <button class="btn btn-white" type="submit">Confirmar pedido <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
      </div>
      <p class="page-sub" style="margin:12px 4px 0;font-size:12px">El precio y el inventario se vuelven a validar al confirmar.</p>
    </form>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\CarritoCliente.blade.php ENDPATH**/ ?>