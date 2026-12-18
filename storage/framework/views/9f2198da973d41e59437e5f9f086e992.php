

<?php $__env->startSection('title', 'Revisa tu correo · DAS Panadería'); ?>
<?php $__env->startSection('page', 'verify'); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/_RecuperarContrasena.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Un paso más</h2>
      <p>Confirma tu correo para dejar tu cuenta lista y enterarte de lo que sale del horno.</p>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('home')); ?>">← Volver al sitio</a></div>
    <section class="auth-card" style="text-align:center">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-celular.jpg')); ?>" alt=""></div></div>
      <h1 class="auth-title">Revisa tu correo</h1>
      <p class="auth-sub">
        <?php if(!empty($correo)): ?>Enviamos un enlace de confirmación a <strong><?php echo e($correo); ?></strong>.<?php else: ?> Enviamos un enlace de confirmación a tu correo.<?php endif; ?>
        Ábrelo para activar tu cuenta.
      </p>
      <p class="form-msg" aria-live="polite"><?php echo e(session('ok')); ?></p>
      <a class="submit" href="<?php echo e(route('login')); ?>" style="text-decoration:none;display:flex;justify-content:center">Ir a iniciar sesión <b class="arrow" aria-hidden="true">→</b></a>
      <p class="switch-line">¿No lo ves? Revisa la carpeta de spam o <a href="<?php echo e(route('register')); ?>">regístrate con otro correo</a>.</p>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\VerificacionCorreo.blade.php ENDPATH**/ ?>