

<?php $__env->startSection('title', 'Nuestro catálogo · DAS Panadería'); ?>
<?php $__env->startSection('page', 'catalogo'); ?>

<?php $__env->startSection('content'); ?>
<main>
  <section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Nuestro pan</span><h1>Tu próximo favorito<br>está aquí.</h1></div>
    <div><p class="p-muted">Panes con carácter, hojaldres crujientes y pequeños caprichos. Todo hecho en nuestro obrador.</p><small style="color:var(--olive);font-weight:600">Elaboración diaria · Consulta disponibilidad en tienda</small></div>
  </section>

  <form class="p-layout" action="<?php echo e(route('catalog.index')); ?>" method="GET">
    <aside class="p-filter">
      <h3>A tu gusto</h3>
      <h4>Categorías</h4>
      <a class="p-cat <?php echo e(!$categoriaActiva ? 'on' : ''); ?>" href="<?php echo e(route('catalog.index')); ?>">Todo el obrador <span><?php echo e(str_pad($categorias->sum('productos_count'), 2, '0', STR_PAD_LEFT)); ?></span></a>
      <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="p-cat <?php echo e($categoriaActiva && $categoriaActiva->id === $c->id ? 'on' : ''); ?>" href="<?php echo e(route('catalog.index', ['categoria' => \Illuminate\Support\Str::slug($c->nombre)])); ?>"><?php echo e($c->nombre); ?> <span><?php echo e(str_pad($c->productos_count, 2, '0', STR_PAD_LEFT)); ?></span></a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      <h4>Precio máximo</h4>
      <input type="range" name="precio_max" min="1000" max="<?php echo e($precioTope); ?>" step="500" value="<?php echo e($precioMax ?? $precioTope); ?>" style="width:100%;accent-color:var(--olive)" oninput="this.nextElementSibling.textContent='$'+Number(this.value).toLocaleString('es-CO')">
      <small class="p-muted">$<?php echo e(number_format($precioMax ?? $precioTope, 0, ',', '.')); ?></small>

      <?php if($categoriaActiva): ?><input type="hidden" name="categoria" value="<?php echo e(\Illuminate\Support\Str::slug($categoriaActiva->nombre)); ?>"><?php endif; ?>
      <p style="margin:18px 0 6px"><button class="p-btn soft" type="submit">Aplicar filtros <?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button></p>
      <p style="text-align:center"><a class="p-muted" style="font-size:12px" href="<?php echo e(route('catalog.index')); ?>">Limpiar filtros</a></p>
      <div class="p-note"><strong>¿Tienes alguna alergia?</strong>Consulta los ingredientes con nuestro equipo antes de elegir.</div>
    </aside>

    <div>
      <div class="p-tools">
        <label class="p-search"><span class="p-circle"><?php echo $__env->make('components.Icono', ['n' => 'search'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span><input type="search" name="q" value="<?php echo e($q); ?>" placeholder="Buscar pan, croissant, ingredientes…" aria-label="Buscar"></label>
        <select class="p-select" name="orden" onchange="this.form.submit()" aria-label="Ordenar">
          <option value="recomendados" <?php if($orden === 'recomendados'): echo 'selected'; endif; ?>>Recomendados</option>
          <option value="precio_asc" <?php if($orden === 'precio_asc'): echo 'selected'; endif; ?>>Precio: menor a mayor</option>
          <option value="precio_desc" <?php if($orden === 'precio_desc'): echo 'selected'; endif; ?>>Precio: mayor a menor</option>
          <option value="nuevos" <?php if($orden === 'nuevos'): echo 'selected'; endif; ?>>Más nuevos</option>
        </select>
      </div>
      <p class="p-count"><?php echo e($products->count()); ?> <?php echo e($products->count() === 1 ? 'producto' : 'productos'); ?> · Hechos con calma</p>

      <div class="p-grid three">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <article class="p-prod">
            <div class="pic">
              <?php if($p->imagen_url): ?><img src="<?php echo e($p->imagen_url); ?>" alt="<?php echo e($p->nombre); ?>" loading="lazy" onerror="this.style.display='none'"><?php endif; ?>
              <?php if($p->categoria): ?><span class="p-pill"><?php echo e($p->categoria->nombre); ?></span><?php endif; ?>
            </div>
            <h3><?php echo e($p->nombre); ?></h3>
            <p><?php echo e($p->descripcion ?: 'Hecho a mano cada mañana.'); ?></p>
            <div class="foot"><strong>$<?php echo e(number_format($p->precio_venta, 0, ',', '.')); ?></strong>
              <a class="p-circle" href="<?php echo e(route('login')); ?>" aria-label="Inicia sesión para pedir"><?php echo $__env->make('components.Icono', ['n' => 'arrow'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></a></div>
          </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <p class="p-muted" style="grid-column:1/-1">No encontramos productos con esos filtros. Prueba con otra búsqueda.</p>
        <?php endif; ?>
      </div>
      <p class="p-muted" style="text-align:center;font-size:13px;margin-top:26px">Has visto todo el obrador. ¿Tienes algún favorito que no está?</p>
    </div>
  </form>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views/presentation/pages/CatalogoPresentacion.blade.php ENDPATH**/ ?>