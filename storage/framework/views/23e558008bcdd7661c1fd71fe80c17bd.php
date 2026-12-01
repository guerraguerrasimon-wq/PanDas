
<?php $modo = $modo ?? 'cliente'; $favoriteIds = $favoriteIds ?? []; ?>
<article class="prod">
<div class="pic">
    <?php if($product->imagen_url): ?>
    <img src="<?php echo e($product->imagen_url); ?>" alt="<?php echo e($product->nombre); ?>" loading="lazy" onerror="this.style.display='none'">
    <?php else: ?>
    <?php echo $__env->make('components.Icono', ['n' => 'bread'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
    <?php if($product->categoria): ?><span class="tag glass"><?php echo e($product->categoria->nombre); ?></span><?php endif; ?>
</div>

<?php if($modo === 'cliente'): ?>
    <form class="heart" action="<?php echo e(route('favorites.toggle', $product->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button class="circle white <?php echo e(in_array($product->id, $favoriteIds) ? 'on' : ''); ?>" type="submit" aria-label="<?php echo e(in_array($product->id, $favoriteIds) ? 'Quitar de favoritos' : 'Guardar en favoritos'); ?>"><?php echo $__env->make('components.Icono', ['n' => 'heart'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    </form>
<?php endif; ?>

<h3><?php echo e($product->nombre); ?></h3>
<p><?php echo e($product->descripcion ?: 'Recién horneado en nuestro obrador.'); ?></p>
<div class="foot">
    <strong>$<?php echo e(number_format($product->precio_venta, 0, ',', '.')); ?></strong>
    <?php if($modo === 'cliente'): ?>
    <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button class="circle" type="submit" aria-label="Agregar <?php echo e($product->nombre); ?> al carrito"><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
    </form>
    <?php else: ?>
    <a class="circle" href="<?php echo e(route('login')); ?>" aria-label="Inicia sesión para pedir"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    <?php endif; ?>
</div>
</article>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\components\TarjetaProducto.blade.php ENDPATH**/ ?>