

<?php $__env->startSection('title', 'Favoritos · DAS Panadería'); ?>
<?php $__env->startSection('page', 'favorites'); ?>

<?php $__env->startSection('content'); ?>
  <div style="display:flex;justify-content:space-between;align-items:end;gap:12px;flex-wrap:wrap">
    <div><h1 class="page-title">Mis favoritos</h1><p class="page-sub" style="margin:0">Siguen disponibles en el catálogo.</p></div>
    <?php if($favorites->count()): ?>
      <form action="<?php echo e(route('favorites.addAll')); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn" type="submit"><?php echo $__env->make('components.Icono', ['n' => 'bag'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Agregar todos al carrito</button></form>
    <?php endif; ?>
  </div>

  <div class="list" style="margin-top:22px">
    <?php $__empty_1 = true; $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fav): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php $p = $fav->product; ?>
      <div class="row">
        <div class="thumb"><?php if($p->imagen_url): ?><img src="<?php echo e($p->imagen_url); ?>" alt="<?php echo e($p->nombre); ?>" loading="lazy" onerror="this.style.display='none'"><?php else: ?> <?php echo $__env->make('components.Icono', ['n' => 'bread'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endif; ?></div>
        <div class="info"><h3><?php echo e($p->nombre); ?></h3><span>$<?php echo e(number_format($p->precio_venta, 0, ',', '.')); ?></span></div>
        <form action="<?php echo e(route('favorites.toggle', $p)); ?>" method="POST"><?php echo csrf_field(); ?><button class="circle soft on" type="submit" aria-label="Quitar <?php echo e($p->nombre); ?> de favoritos"><?php echo $__env->make('components.Icono', ['n' => 'heart'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></form>
        <form action="<?php echo e(route('cart.add', $p)); ?>" method="POST"><?php echo csrf_field(); ?><button class="circle" type="submit" aria-label="Agregar <?php echo e($p->nombre); ?> al carrito"><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></form>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="empty"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'heart'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>Aún no tienes favoritos</h3>Toca el corazón en un producto y lo verás aquí.<br><a class="btn" href="<?php echo e(route('catalog.index')); ?>">Ir al catálogo</a></div>
    <?php endif; ?>
  </div>

  <?php if($favorites->isEmpty() && $sugeridos->count()): ?>
    <section class="section">
      <div class="section-head"><div><span class="kicker">Para empezar</span><h2>Los más pedidos</h2></div></div>
      <div class="grid4"><?php $__currentLoopData = $sugeridos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => [], 'modo' => 'cliente'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    </section>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/client/pages/FavoritosCliente.blade.php ENDPATH**/ ?>