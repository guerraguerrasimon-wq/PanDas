

<?php $__env->startSection('title', 'Inicio · DAS Panadería'); ?>
<?php $__env->startSection('page', 'home'); ?>

<?php $__env->startSection('content'); ?>
  
  <div class="topbar">
    <div class="addr">
      <span class="kicker">Entregar en</span>
      <strong><?php echo e($direccion ?: 'Agrega tu dirección'); ?></strong>
    </div>
    <a class="circle cart-btn" href="<?php echo e(route('cart.index')); ?>" aria-label="Abrir carrito">
      <?php echo $__env->make('components.Icono', ['n' => 'bag'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php if($cartCount > 0): ?><span class="badge"><?php echo e($cartCount); ?></span><?php endif; ?>
    </a>
  </div>

  
  <form class="search" action="<?php echo e(route('catalog.index')); ?>" method="GET" role="search" style="margin-top:14px">
    <?php echo $__env->make('components.Icono', ['n' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <input type="search" name="q" placeholder="¿Qué se te antoja hoy?" aria-label="Buscar productos">
    <button class="circle" type="submit" aria-label="Buscar"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
  </form>

  
  <section aria-label="Promociones">
    <div class="carousel-track" id="promo-track" role="region" aria-roledescription="carrusel" aria-label="Promociones" tabindex="0">
      <article class="promo p1" id="promo-slide-1" role="group" aria-roledescription="diapositiva" aria-label="1 de 3"><div>
        <span class="tag glass">Recién horneado</span>
        <h2>Un buen día empieza con buen pan.</h2>
        <p>Descubre tus favoritos de DAS y pide algo para compartir.</p>
        <a class="btn btn-white" href="<?php echo e(route('catalog.index')); ?>">Explorar catálogo</a>
      </div></article>
      <article class="promo p2" id="promo-slide-2" role="group" aria-roledescription="diapositiva" aria-label="2 de 3"><div>
        <span class="tag glass">Desayunos virales</span>
        <h2>Lo que todos están pidiendo.</h2>
        <p>Las combinaciones que están dando de qué hablar.</p>
        <a class="btn btn-white" href="<?php echo e(route('catalog.index', ['categoria' => 'desayunos-virales'])); ?>">Ver desayunos</a>
      </div></article>
      <article class="promo p3" id="promo-slide-3" role="group" aria-roledescription="diapositiva" aria-label="3 de 3"><div>
        <span class="tag glass">Crazy deals</span>
        <h2><?php echo e($cupon ? $cupon->descripcion : 'Ofertas que se acaban rápido.'); ?></h2>
        <p><?php echo e($cupon ? 'Usa el código '.$cupon->codigo.' al pedir.' : 'Aprovecha los precios especiales de hoy.'); ?></p>
        <a class="btn btn-white" href="<?php echo e(route('offers.index')); ?>">Ver ofertas</a>
      </div></article>
    </div>
    <div class="dots" id="promo-dots" role="group" aria-label="Elegir promoción">
      <button class="on" type="button" aria-label="Mostrar promoción 1" aria-controls="promo-slide-1" aria-pressed="true"></button>
      <button type="button" aria-label="Mostrar promoción 2" aria-controls="promo-slide-2" aria-pressed="false"></button>
      <button type="button" aria-label="Mostrar promoción 3" aria-controls="promo-slide-3" aria-pressed="false"></button>
    </div>
  </section>

  
  <?php if($proximaReserva): ?>
    <section class="section">
      <div class="card sage" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
        <div><span class="kicker">Tu próxima reserva</span>
          <h3 style="font-size:22px;margin-top:4px"><?php echo e($proximaReserva->fecha->translatedFormat('l j \d\e F')); ?> · <?php echo e(substr($proximaReserva->hora, 0, 5)); ?></h3>
          <span class="page-sub" style="margin:0">Mesa para <?php echo e($proximaReserva->personas); ?></span></div>
        <a class="btn" href="<?php echo e(route('reservations.index')); ?>">Ver reservaciones</a>
      </div>
    </section>
  <?php endif; ?>

  
  <section class="section" aria-labelledby="quick-title">
    <div class="section-head"><div><span class="kicker">Elige tu antojo</span><h2 id="quick-title">¿Qué se te antoja?</h2></div></div>
    <div class="bento">
      <a class="tile" href="<?php echo e(route('catalog.index', ['categoria' => 'desayuno-rapido'])); ?>"><?php echo $__env->make('components.Icono', ['n' => 'coffee'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><strong>Desayuno rápido</strong></a>
      <a class="tile" href="<?php echo e(route('catalog.index', ['categoria' => 'desayunos-virales'])); ?>"><?php echo $__env->make('components.Icono', ['n' => 'spark'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><strong>Desayunos virales</strong></a>
      <a class="tile" href="<?php echo e(route('catalog.index', ['categoria' => 'crazy-deals'])); ?>"><?php echo $__env->make('components.Icono', ['n' => 'flame'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><strong>Crazy deals</strong></a>
    </div>
  </section>

  
  <section class="section" aria-labelledby="feat-title">
    <div class="section-head">
      <div><span class="kicker">Hecho en DAS</span><h2 id="feat-title">Favoritos de la casa</h2></div>
      <a href="<?php echo e(route('catalog.index')); ?>">Ver catálogo</a>
    </div>
    <div class="grid4">
      <?php $__empty_1 = true; $__currentLoopData = $destacados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php echo $__env->make('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => $favoriteIds, 'modo' => 'cliente'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty" style="grid-column:1/-1"><h3>Aún no hay productos</h3>Vuelve pronto para ver lo recién horneado.</div>
      <?php endif; ?>
    </div>
  </section>

  
  <section class="section" aria-labelledby="pay-title">
    <div class="section-head"><div><span class="kicker">Pagos</span><h2 id="pay-title">Tus métodos de pago</h2></div><a href="<?php echo e(route('account.show')); ?>">Administrar</a></div>
    <div class="card dark" style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
      <?php if($tarjetas->isEmpty()): ?>
        <div style="display:flex;align-items:center;gap:14px"><span class="circle" style="background:rgba(255,255,255,.12)"><?php echo $__env->make('components.Icono', ['n' => 'card'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
          <div><strong>Aún no tienes métodos guardados</strong><div style="opacity:.65;font-size:13px"><?php echo e($paymentGatewayConfigured ? 'Puedes administrar métodos tokenizados en tu billetera.' : 'La pasarela de pago aún no está configurada.'); ?></div></div></div>
        <a class="btn btn-white" href="<?php echo e(route('wallet.index')); ?>">Ver billetera</a>
      <?php else: ?>
        <?php $__currentLoopData = $tarjetas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div style="display:flex;align-items:center;gap:14px"><span class="circle" style="background:rgba(255,255,255,.12)"><?php echo $__env->make('components.Icono', ['n' => 'card'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <div><strong><?php echo e($t->marca); ?> •••• <?php echo e($t->ultimos4); ?></strong><div style="opacity:.65;font-size:13px"><?php if($t->principal): ?>Principal · <?php endif; ?><?php echo e($t->mes_vencimiento && $t->ano_vencimiento ? sprintf('%02d/%04d', $t->mes_vencimiento, $t->ano_vencimiento) : 'Sin vencimiento disponible'); ?></div></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\DashboardCliente.blade.php ENDPATH**/ ?>