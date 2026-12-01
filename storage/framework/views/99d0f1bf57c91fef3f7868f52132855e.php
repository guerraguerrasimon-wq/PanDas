

<?php $__env->startSection('title', 'Contacto · DAS Panadería'); ?>
<?php $__env->startSection('page', 'contacto'); ?>

<?php $__env->startSection('content'); ?>
<main>
  <section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Contacto</span><h1>Escríbenos.<br>Te respondemos.</h1></div>
    <div><p class="p-muted">Pedidos grandes, eventos o dudas sobre ingredientes. Cuéntanos y te contestamos pronto.</p></div>
  </section>

<section class="p-section">
    <form class="p-form" action="<?php echo e(route('contact.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input class="p-input" name="nombre" value="<?php echo e(old('nombre')); ?>" placeholder="Tu nombre" required maxlength="100" autocomplete="name">
    <input class="p-input" type="email" name="correo" value="<?php echo e(old('correo')); ?>" placeholder="Tu correo" required maxlength="120" autocomplete="email">
    <input class="p-input" name="asunto" value="<?php echo e(old('asunto')); ?>" placeholder="Asunto (opcional)" maxlength="120">
    <textarea class="p-input" name="mensaje" placeholder="¿En qué podemos ayudarte?" required maxlength="2000"><?php echo e(old('mensaje')); ?></textarea>
    <div><button class="p-btn" type="submit">Enviar mensaje <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></div>
    </form>
</section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/presentation/pages/ContactoPresentacion.blade.php ENDPATH**/ ?>