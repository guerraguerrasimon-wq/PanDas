

<?php $__env->startSection('title', 'DAS Panadería · Buenos días. Mejor pan.'); ?>
<?php $__env->startSection('page', 'inicio'); ?>

<?php $__env->startSection('content'); ?>
<main>
<section class="p-hero">
    <div class="p-card p-sage">
    <span class="p-eyebrow">Pan artesano. Sin atajos.</span>
    <h1>Buenos días.<br>Mejor pan.</h1>
    <p class="p-muted" style="max-width:380px">Masa madre, ingredientes honestos y el tiempo que cada hogaza necesita. Así empieza el día en DAS.</p>
    <p style="margin:26px 0 18px"><a class="p-btn" href="<?php echo e(route('catalog.index')); ?>">Descubre nuestro pan <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p>
    <small class="p-muted">Elaborado cada mañana, aquí en nuestro obrador.</small>
    </div>
    <div class="p-photo">
    <img src="<?php echo e(asset('assets/images/presentation/hogaza-masa-madre.jpg')); ?>" alt="Hogaza de masa madre recién horneada" onerror="this.remove()">
    <div class="p-float">
        <div><small>La firma de la casa</small><strong>Hogaza de masa madre</strong><div class="p-muted" style="font-size:12px">Corteza crujiente, interior de otro mundo.</div></div>
        <a class="p-circle" href="<?php echo e(route('catalog.index')); ?>" aria-label="Ver catálogo"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    </div>
    </div>
</section>

<div class="p-four">
    <div><span>01</span>Harinas seleccionadas</div>
    <div><span>02</span>Fermentación natural</div>
    <div><span>03</span>Hecho a mano</div>
    <div><span>04</span>Horneado cada día</div>
</div>

<section class="p-bento">
    <div class="p-card p-olive">
    <h3 style="font-size:28px;max-width:280px">El ingrediente que no se puede acelerar.</h3>
    <div style="display:flex;align-items:end;gap:18px"><span class="p-big">24 h</span><span style="font-size:13px;opacity:.8">de fermentación lenta.<br>Más sabor, mejor textura.</span></div>
    </div>
    <div class="p-card p-white"><span class="p-circle" style="margin-bottom:16px"><?php echo $__env->make('components.Icono', ['n' => 'bread'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>Poco, pero bueno.</h3><p class="p-muted">Harina, agua y sal.<br>Lo demás es oficio.</p></div>
    <div class="p-card p-sand"><span class="p-circle" style="margin-bottom:16px"><?php echo $__env->make('components.Icono', ['n' => 'pin'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><h3>Tu pan de barrio.</h3><p class="p-muted">Un pequeño ritual.<br>Un lugar al que volver.</p></div>
</section>

<section class="p-section">
    <div class="p-head">
    <div><span class="p-eyebrow">Recién salidos del horno</span><h2>Los de siempre. Tus favoritos.</h2></div>
    <a class="p-btn soft" href="<?php echo e(route('catalog.index')); ?>">Ver todo el catálogo <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a>
    </div>
    <div class="p-grid">
    <?php $__empty_1 = true; $__currentLoopData = $destacados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="p-prod">
        <div class="pic">
            <?php if($p->imagen_url): ?><img src="<?php echo e($p->imagen_url); ?>" alt="<?php echo e($p->nombre); ?>" loading="lazy" onerror="this.style.display='none'"><?php endif; ?>
            <?php if($p->categoria): ?><span class="p-pill"><?php echo e($p->categoria->nombre); ?></span><?php endif; ?>
        </div>
        <h3><?php echo e($p->nombre); ?></h3>
        <p><?php echo e($p->descripcion ?: 'Hecho a mano cada mañana.'); ?></p>
        <div class="foot"><strong>$<?php echo e(number_format($p->precio_venta, 0, ',', '.')); ?></strong>
            <a class="p-circle" href="<?php echo e(route('login')); ?>" aria-label="Inicia sesión para pedir <?php echo e($p->nombre); ?>"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="p-muted">Muy pronto verás aquí lo que sale del horno.</p>
    <?php endif; ?>
    </div>
</section>

<section class="p-section p-split">
    <div class="p-photo"><img src="<?php echo e(asset('assets/images/presentation/obrador.jpg')); ?>" alt="Manos amasando en el obrador" onerror="this.remove()"></div>
    <div class="p-card">
    <span class="p-eyebrow">Dentro de DAS</span>
    <h2>Manos a la masa.<br>Corazón en el barrio.</h2>
    <p class="p-muted">Antes de que la ciudad despierte, nuestro obrador ya está en marcha. Amasamos a mano y horneamos en pequeñas tandas para que el pan llegue como tiene que llegar.</p>
    <p><a class="p-btn soft" href="<?php echo e(route('about')); ?>">Conoce el obrador <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></p>
    </div>
</section>

<section class="p-section">
    <h2 style="font-size:clamp(26px,4vw,36px);font-weight:500">El buen pan, sin complicaciones.</h2>
    <div class="p-steps">
    <div class="p-step"><b>01</b><div><strong>Encuentra tu favorito</strong><span>Explora panes, bollería y dulces.</span></div></div>
    <div class="p-step"><b>02</b><div><strong>Elige con tranquilidad</strong><span>Consulta ingredientes y disponibilidad.</span></div></div>
    <div class="p-step"><b>03</b><div><strong>Pásate por DAS</strong><span>Te esperamos con el horno encendido.</span></div></div>
    </div>
</section>

<section class="p-section p-cta">
    <div><h2>Siempre hay un buen motivo para pasar por DAS.</h2><p class="p-muted" style="font-size:13px">Lun–sáb · 07:30–20:00 &nbsp;/&nbsp; Dom · 08:00–14:00</p></div>
    <div><a class="p-btn" href="<?php echo e(route('stores.index')); ?>">Encuentra tu DAS</a><p class="p-muted" style="font-size:12px">Pan recién hecho. Te esperamos.</p></div>
</section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\presentation\pages\InicioPresentacion.blade.php ENDPATH**/ ?>