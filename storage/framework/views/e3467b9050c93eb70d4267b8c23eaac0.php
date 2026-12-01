

<?php $__env->startSection('title', 'El obrador · DAS Panadería'); ?>
<?php $__env->startSection('page', 'nosotros'); ?>

<?php $__env->startSection('content'); ?>
<main>
  <section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / El obrador</span><h1>Manos a la masa.<br>Corazón en el barrio.</h1></div>
    <div><p class="p-muted">DAS nació como una panadería de barrio: pocas cosas, bien hechas, y la puerta abierta desde temprano.</p></div>
  </section>

  <section class="p-section p-split">
    <div class="p-photo"><img src="<?php echo e(asset('assets/images/presentation/obrador.jpg')); ?>" alt="El obrador de DAS" onerror="this.remove()"></div>
    <div class="p-card">
      <span class="p-eyebrow">Nuestra forma de trabajar</span>
      <h2>Tiempo, harina y oficio.</h2>
      <p class="p-muted">Fermentamos la masa durante horas, amasamos a mano y horneamos en tandas pequeñas. Así el pan sale cuando está listo, no cuando hay prisa.</p>
    </div>
  </section>

  <section class="p-section p-bento">
    <div class="p-card p-olive"><h3 style="font-size:26px">Ingredientes honestos</h3><p style="opacity:.85">Harinas seleccionadas, agua, sal y masa madre. Sin atajos.</p></div>
    <div class="p-card p-white"><h3>Horneado cada día</h3><p class="p-muted">Lo que ves en el mostrador salió del horno hoy.</p></div>
    <div class="p-card p-sand"><h3>Para el barrio</h3><p class="p-muted">Un lugar al que volver cada mañana.</p></div>
  </section>

  <section class="p-section p-cta">
    <div><h2>¿Quieres conocernos?</h2><p class="p-muted" style="font-size:13px">Pásate por cualquiera de nuestros puntos.</p></div>
    <a class="p-btn" href="<?php echo e(route('stores.index')); ?>">Ver ubicaciones</a>
  </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\presentation\pages\NosotrosPresentacion.blade.php ENDPATH**/ ?>