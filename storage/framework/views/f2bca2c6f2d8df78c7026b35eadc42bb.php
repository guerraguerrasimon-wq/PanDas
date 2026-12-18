

<?php $__env->startSection('title', 'Recuperar contraseña · DAS Panadería'); ?>
<?php $__env->startSection('page', 'recover'); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/_RecuperarContrasena.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page panel-right">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="<?php echo e(asset('assets/images/general/login-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Te ayudamos a volver</h2>
      <p>Escribe tu correo y te enviaremos un enlace para crear una contraseña nueva.</p>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('login')); ?>">← Volver a iniciar sesión</a></div>
    <section class="auth-card">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/login-celular.jpg')); ?>" alt=""></div></div>
      <h1 class="auth-title">Recupera tu contraseña</h1>
      <p class="auth-sub">Te enviaremos un enlace para restablecerla. Es válido por 60 minutos.</p>

      <form id="recover-form" method="POST" action="<?php echo e(route('password.email')); ?>" novalidate>
        <?php echo csrf_field(); ?>
        <div class="field" id="email-field">
          <label class="label" for="email">Correo</label>
          <div class="control"><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" inputmode="email" placeholder="Ej. camila@correo.com" autocomplete="email" autocapitalize="none" spellcheck="false" required autofocus><span class="ok-icon" aria-hidden="true">✓</span></div>
          <p class="field-error" id="email-error"><?php echo e($errors->first('email')); ?></p>
        </div>
        <p class="form-msg" id="form-msg" aria-live="polite"><?php echo e(session('ok')); ?></p>
        <button class="submit" id="submit" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Enviar enlace</span><b class="arrow" aria-hidden="true">→</b></button>
      </form>

      <p class="switch-line">¿Ya la recordaste? <a href="<?php echo e(route('login')); ?>">Inicia sesión</a></p>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\RecuperarContrasena.blade.php ENDPATH**/ ?>