

<?php $__env->startSection('title', 'Catálogo · DAS Panadería'); ?>
<?php $__env->startSection('page', 'catalog'); ?>

<?php $__env->startSection('content'); ?>
  <h1 class="page-title">Catálogo</h1>
  <p class="page-sub">Guarda tus favoritos con el corazón y agrégalos al carrito cuando quieras.</p>

  <form class="search" action="<?php echo e(route('catalog.index')); ?>" method="GET" role="search">
    <?php if($categoriaActiva): ?><input type="hidden" name="categoria" value="<?php echo e(\Illuminate\Support\Str::slug($categoriaActiva->nombre)); ?>"><?php endif; ?>
    <?php echo $__env->make('components.Icono', ['n' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <input type="search" name="q" value="<?php echo e($q); ?>" placeholder="¿Qué se te antoja hoy?" aria-label="Buscar productos">
    <button class="circle" type="submit" aria-label="Buscar"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
  </form>

  <div class="chips">
    <a class="chip <?php echo e(!$categoriaActiva ? 'on' : ''); ?>" href="<?php echo e(route('catalog.index')); ?>">Todo</a>
    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a class="chip <?php echo e($categoriaActiva && $categoriaActiva->id === $c->id ? 'on' : ''); ?>" href="<?php echo e(route('catalog.index', ['categoria' => \Illuminate\Support\Str::slug($c->nombre)])); ?>"><?php echo e($c->nombre); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  <div class="grid4">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <?php echo $__env->make('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => $favoriteIds, 'modo' => 'cliente'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="empty" style="grid-column:1/-1"><span class="ico"><?php echo $__env->make('components.Icono', ['n' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>No encontramos nada</h3>Prueba con otra búsqueda o categoría.<br><a class="btn" href="<?php echo e(route('catalog.index')); ?>">Ver todo</a></div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/client/pages/CatalogoCliente.blade.php ENDPATH**/ ?>