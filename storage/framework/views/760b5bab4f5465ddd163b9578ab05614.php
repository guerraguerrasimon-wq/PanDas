<?php $pg = trim($__env->yieldContent('page')); ?>
<header class="p-nav">
  <a class="p-logo" href="<?php echo e(route('home')); ?>" aria-label="DAS Panadería, inicio">DAS<small>PANADERÍA</small></a>

  <nav class="p-links" id="p-links" aria-label="Principal">
    <a href="<?php echo e(route('home')); ?>" class="<?php echo e($pg === 'inicio' ? 'on' : ''); ?>">Inicio</a>
    <a href="<?php echo e(route('catalog.index')); ?>" class="<?php echo e($pg === 'catalogo' ? 'on' : ''); ?>">Nuestro catálogo</a>
    <a href="<?php echo e(route('about')); ?>" class="<?php echo e($pg === 'nosotros' ? 'on' : ''); ?>">El obrador</a>
    <a href="<?php echo e(route('stores.index')); ?>" class="<?php echo e($pg === 'ubicaciones' ? 'on' : ''); ?>">Visítanos</a>
    <a href="<?php echo e(route('contact.index')); ?>" class="<?php echo e($pg === 'contacto' ? 'on' : ''); ?>">Contacto</a>
  </nav>

  <div class="p-actions">
    <?php if(auth()->guard()->check()): ?>
      <a class="p-btn" href="<?php echo e(route('home')); ?>">Mi cuenta <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    <?php else: ?>
      <a class="p-btn soft" href="<?php echo e(route('register')); ?>">Registrarse <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
      <a class="p-btn soft" href="<?php echo e(route('login')); ?>">Iniciar sesión <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    <?php endif; ?>
    <button class="p-circle p-menu-btn" id="p-menu-btn" type="button" aria-label="Abrir menú"><?php echo $__env->make('components.Icono', ['n' => 'menu'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
  </div>
</header>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/NavbarPresentacion.blade.php ENDPATH**/ ?>