

<?php $__env->startSection('title', 'Cuenta lista · DAS Panadería'); ?>
<?php $__env->startSection('page', 'confirmation'); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/_RecuperarContrasena.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>¡Bienvenido a DAS!</h2>
      <p>Tu cuenta está lista. Ya puedes guardar tus favoritos y hacer tus pedidos.</p>
      <ol class="steps" id="steps">
        <li class="step"><span class="num">1</span>Tus datos</li>
        <li class="step"><span class="num">2</span>Tu contraseña</li>
        <li class="step is-active"><span class="num">3</span>Listo para entrar</li>
      </ol>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('home')); ?>">← Volver al sitio</a></div>
    <section class="auth-card" style="text-align:center">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-celular.jpg')); ?>" alt=""></div></div>
      <div class="seg-progress" aria-hidden="true"><i class="on"></i><i class="on"></i><i class="on"></i></div>
      <h1 class="auth-title">¡Tu cuenta está lista!</h1>
      <p class="auth-sub">Gracias por confirmar tu correo. El pan de siempre te está esperando.</p>
      <?php if(auth()->guard()->check()): ?>
        <a class="submit" href="<?php echo e(route('home')); ?>" style="text-decoration:none;display:flex;justify-content:center">Ir a mi inicio <b class="arrow" aria-hidden="true">→</b></a>
      <?php else: ?>
        <a class="submit" href="<?php echo e(route('login')); ?>" style="text-decoration:none;display:flex;justify-content:center">Iniciar sesión <b class="arrow" aria-hidden="true">→</b></a>
      <?php endif; ?>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\ConfirmacionCorreo.blade.php ENDPATH**/ ?>