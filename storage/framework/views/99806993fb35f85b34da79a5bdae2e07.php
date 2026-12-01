

<?php $__env->startSection('title', 'Ubicaciones · DAS Panadería'); ?>
<?php $__env->startSection('page', 'ubicaciones'); ?>

<?php $__env->startSection('content'); ?>
<main>
<section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Nuestro pan</span><h1>Nuestras ubicaciones<br>exclusivamente para ti</h1></div>
    <div><p class="p-muted">Panes con carácter, hojaldres crujientes y pequeños caprichos. Todo hecho en nuestro obrador.</p><small style="color:var(--olive);font-weight:600">Elaboración diaria · Consulta disponibilidad en tienda</small></div>
</section>

<form class="p-layout" action="<?php echo e(route('stores.index')); ?>" method="GET">
    <aside class="p-filter">
    <h3>Filtro de ubicaciones</h3>
    <h4>Zonas</h4>
    <a class="p-cat <?php echo e(!$zona ? 'on' : ''); ?>" href="<?php echo e(route('stores.index')); ?>">Todas <span><?php echo e(str_pad($zonas->sum(), 2, '0', STR_PAD_LEFT)); ?></span></a>
    <?php $__currentLoopData = $zonas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nombre => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="p-cat <?php echo e($zona === $nombre ? 'on' : ''); ?>" href="<?php echo e(route('stores.index', ['zona' => $nombre])); ?>"><?php echo e($nombre); ?> <span><?php echo e(str_pad($total, 2, '0', STR_PAD_LEFT)); ?></span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($zona): ?><input type="hidden" name="zona" value="<?php echo e($zona); ?>"><?php endif; ?>
    <p style="text-align:center;margin-top:16px"><a class="p-muted" style="font-size:12px" href="<?php echo e(route('stores.index')); ?>">Limpiar filtros</a></p>
    <div class="p-note"><strong>¿Tienes alguna alergia?</strong>Consulta los ingredientes con nuestro equipo antes de elegir.</div>
    </aside>

    <div>
    <div class="p-tools">
        <label class="p-search"><span class="p-circle"><?php echo $__env->make('components.Icono', ['n' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Buscar un barrio o una dirección…" aria-label="Buscar ubicación"></label>
        <button class="p-btn" type="submit">Buscar</button>
    </div>
    <p class="p-count"><?php echo e($tiendas->count()); ?> <?php echo e($tiendas->count() === 1 ? 'ubicación' : 'ubicaciones'); ?></p>

    <div class="p-grid three">
        <?php $__empty_1 = true; $__currentLoopData = $tiendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="p-store">
            <div class="p-photo"><?php if($t->imagen): ?><img src="<?php echo e(asset($t->imagen)); ?>" alt="<?php echo e($t->nombre); ?>" onerror="this.remove()"><?php endif; ?><span class="p-pill"><?php echo e($t->etiqueta ?: 'Punto DAS'); ?></span></div>
            <h3><?php echo e($t->nombre); ?></h3>
            <p>Dirección: <?php echo e($t->direccion); ?></p>
            <?php if($t->telefono): ?><p>Teléfono: <?php echo e($t->telefono); ?></p><?php endif; ?>
            <div class="foot">Visítanos <a class="p-circle" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode($t->direccion.', '.$t->zona)); ?>" aria-label="Ver <?php echo e($t->nombre); ?> en el mapa"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="p-muted" style="grid-column:1/-1">Aún no tenemos puntos en esa zona.</p>
        <?php endif; ?>
    </div>
    </div>
</form>

<section class="p-section">
    <div class="p-card p-sand" id="sugerir">
    <h3 style="font-size:24px;font-weight:600">¿Tienes alguna sugerencia de nueva ubicación?</h3>
    <p class="p-muted">Cuéntanos en qué barrio te gustaría encontrarnos.</p>
    <form class="p-form" action="<?php echo e(route('stores.suggest')); ?>" method="POST" style="max-width:none;grid-template-columns:1fr 1fr auto;align-items:center">
        <?php echo csrf_field(); ?>
        <input class="p-input" name="barrio" placeholder="Barrio o zona" required maxlength="120">
        <input class="p-input" type="email" name="correo" placeholder="Tu correo (opcional)" maxlength="120">
        <button class="p-btn" type="submit">Enviar</button>
    </form>
    </div>
</section>

<section class="p-section p-cta">
    <div><h2>El buen pan tiene su momento.</h2><p class="p-muted" style="font-size:13px">Horneamos en pequeñas tandas. La selección puede variar a lo largo del día.</p></div>
    <a class="p-btn" href="<?php echo e(route('catalog.index')); ?>">Consulta el catálogo</a>
</section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/presentation/pages/UbicacionesPresentacion.blade.php ENDPATH**/ ?>