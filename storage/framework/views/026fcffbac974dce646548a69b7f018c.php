

<?php $__env->startSection('title', 'Iniciar sesión · DAS Panadería'); ?>
<?php $__env->startSection('page', 'login'); ?>

<?php $__env->startPush('head'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/Login.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page panel-right">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img auth-panel-img" src="<?php echo e(asset('assets/images/general/login-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Bienvenido de nuevo</h2>
      <p>Entra para ver tus favoritos y estar al día de lo que sale del horno.</p>
      <ul class="feature-list">
        <li>Tus favoritos siempre a la mano</li>
        <li>Avisos de lo recién horneado</li>
        <li>Tu punto de recogida preferido</li>
      </ul>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('home')); ?>">← Volver al sitio</a></div>
    <section class="auth-card">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/login-celular.jpg')); ?>" alt=""></div></div>
      <h1 class="auth-title">Iniciar sesión</h1>
      <p class="auth-sub">Continúa con tu cuenta de DAS Panadería.</p>

      <form id="login-form" method="POST" action="<?php echo e(route('login')); ?>" novalidate>
        <?php echo csrf_field(); ?>
        <div class="field" id="email-field">
          <label class="label" for="email">Correo</label>
          <div class="control"><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" inputmode="email" placeholder="Ej. camila@correo.com" autocomplete="email" autocapitalize="none" spellcheck="false" required><span class="ok-icon" aria-hidden="true">✓</span></div>
          <p class="field-error" id="email-error"><?php echo e($errors->first('email')); ?></p>
        </div>
        <div class="field" id="password-field">
          <div class="label-row"><label class="label" for="password">Contraseña</label><a class="link-btn" href="<?php echo e(route('password.request')); ?>">¿Olvidaste tu contraseña?</a></div>
          <div class="control has-toggle"><input id="password" name="password" type="password" placeholder="Tu contraseña" autocomplete="current-password" required><span class="ok-icon" aria-hidden="true">✓</span><button type="button" class="eye" data-toggle-password aria-label="Mostrar contraseña" aria-pressed="false"><svg class="on-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 6.2A10.7 10.7 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.7A16.6 16.6 0 0 0 2 12s3.6 6 10 6c1.6 0 3-.4 4.3-1"/><path d="M9.9 10a3 3 0 0 0 4.1 4.1"/></svg></button></div>
          <p class="field-error" id="password-error"><?php echo e($errors->first('password')); ?></p>
        </div>
        <p class="form-msg" id="form-msg" aria-live="polite"><?php echo e(session('ok')); ?></p>
        <button class="submit" id="submit" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Iniciar sesión</span><b class="arrow" aria-hidden="true">→</b></button>
      </form>

      <div class="divider"><span>o</span></div>
      <div class="social-row compact">
        <button type="button" class="social-btn" data-provider="google" aria-label="Continuar con Google"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span class="txt">Google</span></button>
        <button type="button" class="social-btn" data-provider="microsoft" aria-label="Continuar con Microsoft"><svg viewBox="0 0 23 23" aria-hidden="true"><path fill="#f25022" d="M1 1h10v10H1z"/><path fill="#7fba00" d="M12 1h10v10H12z"/><path fill="#00a4ef" d="M1 12h10v10H1z"/><path fill="#ffb900" d="M12 12h10v10H12z"/></svg><span class="txt">Microsoft</span></button>
      </div>
      <p class="switch-line">¿Necesitas una cuenta? <a href="<?php echo e(route('register')); ?>">Regístrate</a></p>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  // Ver / ocultar contraseña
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

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\LoginAutenticacion.blade.php ENDPATH**/ ?>