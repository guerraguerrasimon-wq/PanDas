

<?php $__env->startSection('title', 'Crear cuenta · DAS Panadería'); ?>
<?php $__env->startSection('page', 'register'); ?>

<?php $__env->startPush('head'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/auth/_Registro.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-panel.jpg')); ?>" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Únete a DAS</h2>
      <p>Crea tu cuenta para guardar tus favoritos y enterarte de lo que sale del horno.</p>
      <ol class="steps" id="steps">
        <li class="step is-active" data-step="1"><span class="num">1</span>Tus datos</li>
        <li class="step" data-step="2"><span class="num">2</span>Tu contraseña</li>
        <li class="step" data-step="3"><span class="num">3</span>Listo para entrar</li>
      </ol>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="<?php echo e(route('home')); ?>">← Volver al sitio</a></div>
    <section class="auth-card">
      <div class="m-hero"><div class="img-slot"><img class="slot-img" src="<?php echo e(asset('assets/images/general/registro-celular.jpg')); ?>" alt=""></div></div>

      <div class="welcome">
        <h1 class="auth-title">Crea tu cuenta</h1>
        <p class="auth-sub">Guarda tus favoritos y entérate de lo que sale del horno. Regístrate en menos de un minuto.</p>
        <div class="seg-progress" aria-hidden="true"><i class="on"></i><i></i><i></i></div>
        <div class="stack">
          <button type="button" class="social-btn" data-provider="google"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span>Continuar con Google</span></button>
          <button type="button" class="social-btn" data-provider="microsoft"><svg viewBox="0 0 23 23" aria-hidden="true"><path fill="#f25022" d="M1 1h10v10H1z"/><path fill="#7fba00" d="M12 1h10v10H12z"/><path fill="#00a4ef" d="M1 12h10v10H1z"/><path fill="#ffb900" d="M12 12h10v10H12z"/></svg><span>Continuar con Microsoft</span></button>
          <button type="button" class="submit" id="go-form">Registrarme con correo <b aria-hidden="true">→</b></button>
        </div>
        <p class="switch-line">¿Ya tienes cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión</a></p>
      </div>

      <div class="form-wrap">
        <button type="button" class="back-step" id="back-welcome">← Atrás</button>
        <h1 class="auth-title">Crea tu cuenta</h1>
        <p class="auth-sub">Ingresa tus datos para registrarte en DAS.</p>
        <div class="seg-progress" id="seg-progress" aria-hidden="true"><i class="on"></i><i></i><i></i></div>
        <div class="social-row desktop-only">
          <button type="button" class="social-btn" data-provider="google"><svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg><span>Google</span></button>
          <button type="button" class="social-btn" data-provider="microsoft"><svg viewBox="0 0 23 23" aria-hidden="true"><path fill="#f25022" d="M1 1h10v10H1z"/><path fill="#7fba00" d="M12 1h10v10H12z"/><path fill="#00a4ef" d="M1 12h10v10H1z"/><path fill="#ffb900" d="M12 12h10v10H12z"/></svg><span>Microsoft</span></button>
        </div>
        <div class="divider desktop-only"><span>o</span></div>

        <form id="register-form" method="POST" action="<?php echo e(route('register.procesar')); ?>" novalidate>
          <?php echo csrf_field(); ?>
          <div class="two-col">
            <div class="field" id="first-field">
              <label class="label" for="first">Nombre</label>
              <div class="control"><input id="first" name="first" type="text" value="<?php echo e(old('first')); ?>" placeholder="Ej. Camila" autocomplete="given-name" autocapitalize="words" maxlength="80" required><span class="ok-icon" aria-hidden="true">✓</span></div>
              <p class="field-error" id="first-error"><?php echo e($errors->first('first')); ?></p>
            </div>
            <div class="field" id="last-field">
              <label class="label" for="last">Apellido</label>
              <div class="control"><input id="last" name="last" type="text" value="<?php echo e(old('last')); ?>" placeholder="Ej. Rojas" autocomplete="family-name" autocapitalize="words" maxlength="80" required><span class="ok-icon" aria-hidden="true">✓</span></div>
              <p class="field-error" id="last-error"><?php echo e($errors->first('last')); ?></p>
            </div>
          </div>

          <div class="field" id="email-field">
            <label class="label" for="email">Correo</label>
            <div class="control"><input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" inputmode="email" placeholder="Ej. camila@correo.com" autocomplete="email" autocapitalize="none" spellcheck="false" required><span class="ok-icon" aria-hidden="true">✓</span></div>
            <p class="field-error" id="email-error"><?php echo e($errors->first('email')); ?></p>
          </div>

          <div class="field" id="phone-field">
            <label class="label" for="phone-country">Teléfono</label>
            <div class="control select">
              <select id="phone-country" name="phone_country" required>
                <option value="" disabled <?php echo e(old('phone_country') ? '' : 'selected'); ?> hidden>Selecciona el país</option>
                <option value="CO" <?php echo e(old('phone_country') === 'CO' ? 'selected' : ''); ?>>Colombia (+57)</option>
                <option value="US" <?php echo e(old('phone_country') === 'US' ? 'selected' : ''); ?>>Estados Unidos (+1)</option>
              </select>
            </div>
            <div class="reveal" id="phone-reveal" inert>
              <div>
                <div class="control prefixed"><span class="prefix" id="phone-prefix">+57</span><input id="phone-number" name="phone" type="tel" value="<?php echo e(old('phone')); ?>" inputmode="numeric" pattern="[0-9]{10}" autocomplete="tel-national" enterkeyhint="next" maxlength="10" placeholder="3001234567" aria-label="Número de teléfono" required><span class="ok-icon" aria-hidden="true">✓</span></div>
              </div>
            </div>
            <p class="field-error" id="phone-error"><?php echo e($errors->first('phone')); ?></p>
          </div>

          <div class="field" id="lang-field">
            <label class="label" for="lang">País / Idioma</label>
            <div class="control select">
              <select id="lang" name="lang" required>
                <option value="" disabled <?php echo e(old('lang') ? '' : 'selected'); ?> hidden>Selecciona tu país e idioma</option>
                <option value="CO-es" <?php echo e(old('lang') === 'CO-es' ? 'selected' : ''); ?>>Colombia · Español</option>
                <option value="US-en" <?php echo e(old('lang') === 'US-en' ? 'selected' : ''); ?>>Estados Unidos · English</option>
              </select>
              <span class="ok-icon" aria-hidden="true">✓</span>
            </div>
            <p class="field-error" id="lang-error"><?php echo e($errors->first('lang')); ?></p>
          </div>

          <div class="field" id="password-field">
            <label class="label" for="password">Contraseña</label>
            <div class="control has-toggle"><input id="password" name="password" type="password" placeholder="Crea una contraseña" autocomplete="new-password" required><span class="ok-icon" aria-hidden="true">✓</span><button type="button" class="eye" data-toggle-password aria-label="Mostrar contraseña" aria-pressed="false"><svg class="on-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 6.2A10.7 10.7 0 0 1 12 6c6.4 0 10 6 10 6a17 17 0 0 1-3.2 3.9M6.6 7.7A16.6 16.6 0 0 0 2 12s3.6 6 10 6c1.6 0 3-.4 4.3-1"/><path d="M9.9 10a3 3 0 0 0 4.1 4.1"/></svg></button></div>
            <div class="meter" id="meter" data-level=""><i></i><i></i><i></i></div>
            <p class="meter-label" id="meter-label">Mínimo 8 caracteres.</p>
            <p class="field-error" id="password-error"><?php echo e($errors->first('password')); ?></p>
          </div>

          <div class="field" id="terms-field">
            <label class="check"><input type="checkbox" id="terms" name="terms" value="1" <?php echo e(old('terms') ? 'checked' : ''); ?>><span>Acepto los <a href="#">términos de uso</a> y la <a href="#">política de tratamiento de datos</a>.</span></label>
            <p class="field-error" id="terms-error"><?php echo e($errors->first('terms')); ?></p>
          </div>

          <p class="form-msg" id="form-msg" aria-live="polite"><?php echo e($errors->first('general')); ?></p>
          <button class="submit" id="submit" type="submit"><span class="spinner" aria-hidden="true"></span><span class="submit-label">Crear cuenta</span><b class="arrow" aria-hidden="true">→</b></button>
        </form>

        <p class="switch-line">¿Ya tienes cuenta? <a href="<?php echo e(route('login')); ?>">Inicia sesión</a></p>
      </div>
    </section>
  </main>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
  var form = document.getElementById('register-form');
  var first = document.getElementById('first');
  var last = document.getElementById('last');
  var phoneCountry = document.getElementById('phone-country');
  var phoneNumber = document.getElementById('phone-number');
  var namePattern = /^[\p{L}]+(?:\s+[\p{L}]+)*$/u;

  function normalizeName(input) {
    input.value = input.value.trim().replace(/\s+/g, ' ');
  }

  function checkName(input, errorId, label) {
    var value = input.value.trim().replace(/\s+/g, ' ');
    var message = !value
      ? 'Ingresa tu ' + label + '.'
      : (!namePattern.test(value) ? 'Usa solo letras y espacios en tu ' + label + '.' : '');
    var field = input.closest('.field');
    field.classList.toggle('is-invalid', Boolean(message));
    field.classList.toggle('is-valid', !message && Boolean(value));
    document.getElementById(errorId).textContent = message;
    return message;
  }

  function checkPhone() {
    var message = !phoneCountry.value
      ? 'Selecciona Colombia o Estados Unidos.'
      : (!/^\d{10}$/.test(phoneNumber.value) ? 'El teléfono debe tener exactamente 10 dígitos.' : '');
    var field = phoneNumber.closest('.field');
    field.classList.toggle('is-invalid', Boolean(message));
    field.classList.toggle('is-valid', !message);
    document.getElementById('phone-error').textContent = message;
    return message;
  }

  [first, last].forEach(function (input) {
    input.addEventListener('blur', function () { normalizeName(input); });
    input.addEventListener('input', function () {
      var errorId = input === first ? 'first-error' : 'last-error';
      checkName(input, errorId, input === first ? 'nombre' : 'apellido');
    });
  });

  phoneNumber.addEventListener('input', function () {
    phoneNumber.value = phoneNumber.value.replace(/\D/g, '').slice(0, 10);
    checkPhone();
  });
  phoneCountry.addEventListener('change', checkPhone);

  form.addEventListener('submit', function (event) {
    normalizeName(first);
    normalizeName(last);
    var errors = [
      checkName(first, 'first-error', 'nombre'),
      checkName(last, 'last-error', 'apellido'),
      checkPhone()
    ];
    var message = errors.find(Boolean);
    if (message) {
      event.preventDefault();
      document.getElementById('form-msg').textContent = message;
      (errors[0] ? first : errors[1] ? last : (!phoneCountry.value ? phoneCountry : phoneNumber)).focus();
    }
  });

  // Ver / ocultar contraseña
  document.querySelectorAll('[data-toggle-password]').forEach(function (b) {
    b.addEventListener('click', function () {
      var i = b.closest('.control').querySelector('input'), show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      b.setAttribute('aria-pressed', show);
      b.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
  });

  // Pantalla de bienvenida → formulario (celular)
  var card = document.querySelector('.auth-card'), welcome = card.querySelector('.welcome'), wrap = card.querySelector('.form-wrap');
  document.getElementById('go-form').addEventListener('click', function () { welcome.style.display = 'none'; wrap.style.display = 'block'; });
  document.getElementById('back-welcome').addEventListener('click', function () { welcome.style.display = ''; wrap.style.display = ''; });
  <?php if($errors->any()): ?> welcome.style.display = 'none'; wrap.style.display = 'block'; <?php endif; ?>

  // Teléfono: aparece al elegir el país
  var pc = document.getElementById('phone-country'), rev = document.getElementById('phone-reveal'), pre = document.getElementById('phone-prefix');
  function phone() {
    if (!pc.value) return;
    pre.textContent = pc.value === 'US' ? '+1' : '+57';
    rev.removeAttribute('inert'); rev.classList.add('open', 'is-open'); rev.style.gridTemplateRows = '1fr';
  }
  pc.addEventListener('change', phone); phone();

  // Medidor de contraseña
  var pw = document.getElementById('password'), meter = document.getElementById('meter'), lab = document.getElementById('meter-label');
  pw.addEventListener('input', function () {
    var v = pw.value, s = (v.length >= 8) + (/[A-Z]/.test(v) && /[a-z]/.test(v)) + (/\d/.test(v) && /[^A-Za-z0-9]/.test(v));
    meter.dataset.level = v ? ['weak', 'weak', 'mid', 'strong'][s] : '';
    lab.textContent = !v ? 'Mínimo 8 caracteres.' : (s >= 3 ? 'Contraseña segura.' : s === 2 ? 'Puede mejorar.' : 'Muy débil.');
  });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.LayoutAutenticacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\auth\RegistroAutenticacion.blade.php ENDPATH**/ ?>