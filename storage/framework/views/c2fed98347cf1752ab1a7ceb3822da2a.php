

<?php $__env->startSection('title', 'Nueva contraseña · DAS Panadería'); ?>
<?php $__env->startSection('page', 'reset'); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/_RecuperarContrasena.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page panel-right">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="<?php echo e(asset('assets/images/general/login-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Casi listo</h2>
      <p>Elige una contraseña nueva para tu cuenta. Usa al menos 8 caracteres.</p>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('login')); ?>">← Volver a iniciar sesión</a></div>
    <section class="auth-card">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/login-celular.jpg')); ?>" alt=""></div></div>
      <h1 class="auth-title">Crea tu nueva contraseña</h1>
      <p class="auth-sub">Después podrás iniciar sesión con ella.</p>

      <form id="reset-form" method="POST" action="<?php echo e(route('password.update')); ?>" novalidate>
        <?php echo csrf_field(); ?>
        <input type="hidden" name="token" value="<?php echo e($token); ?>">
        <div class="field" id="email-field">
          <label class="label" for="email">Correo</label>
          <div class="control"><input id="email" name="email" type="email" value="<?php echo e(old('email', $email)); ?>" inputmode="email" autocomplete="email" autocapitalize="none" spellcheck="false" required><span class="ok-icon" aria-hidden="true">✓</span></div>
          <p class="field-error" id="email-error"><?php echo e($errors->first('email')); ?></p>
        </div>
        <div class="field" id="password-field">
          <label class="label" for="password">Contraseña nueva</label>
          <div class="control has-toggle"><input id="password" name="password" type="password" placeholder="Mínimo 8 caracteres" autocomplete="new-password" required><span class="ok-icon" aria-hidden="true">✓</span><button type="button" class="eye" data-toggle-password aria-label="Mostrar contraseña" aria-pressed="false"><svg class="on-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 6.2A10.7 10.7 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.7A16.6 16.6 0 0 0 2 12s3.6 6 10 6c1.6 0 3-.4 4.3-1"/><path d="M9.9 10a3 3 0 0 0 4.1 4.1"/></svg></button></div>
          <p class="field-error" id="password-error"><?php echo e($errors->first('password')); ?></p>
        </div>
        <div class="field" id="confirm-field">
          <label class="label" for="password_confirmation">Repite la contraseña</label>
          <div class="control"><input id="password_confirmation" name="password_confirmation" type="password" placeholder="Escríbela otra vez" autocomplete="new-password" required><span class="ok-icon" aria-hidden="true">✓</span></div>
        </div>
        <p class="form-msg" id="form-msg" aria-live="polite"><?php echo e($errors->first('token')); ?></p>
        <button class="submit" id="submit" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Guardar contraseña</span><b class="arrow" aria-hidden="true">→</b></button>
      </form>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  document.querySelectorAll('[data-toggle-password]').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = b.closest('.control').querySelector('input'), show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      b.setAttribute('aria-pressed', show);
      b.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
  });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\NuevaContrasena.blade.php ENDPATH**/ ?>