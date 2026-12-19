

<?php $__env->startSection('title', 'Cuenta · DAS Panadería'); ?>
<?php $__env->startSection('page', 'account'); ?>

<?php
  $legales = [
    'terminos'   => ['Términos y condiciones', 'Aquí irán los términos y condiciones de uso de DAS Panadería. (Texto pendiente de revisión legal.)'],
    'privacidad' => ['Política de privacidad', 'Aquí irá la política de privacidad y tratamiento de datos personales. (Texto pendiente de revisión legal.)'],
    'relevante'  => ['Información relevante', 'Aquí irá la información relevante para el consumidor: horarios, entregas, cambios y devoluciones. (Texto pendiente.)'],
    'datos'      => ['Autorización para tratamiento de datos', 'Aquí irá el texto de autorización de tratamiento de datos personales. (Texto pendiente de revisión legal.)'],
  ];
  $m = fn ($n) => view('components.Icono', ['n' => $n])->render();
?>

<?php $__env->startSection('content'); ?>
  
  <div class="cuenta-perfil">
    <span class="cuenta-avatar"><?php echo e(mb_strtoupper(mb_substr($user->nombres, 0, 1))); ?></span>
    <div>
      <h1 class="cuenta-nombre"><?php echo e($user->nombres); ?> <?php echo e($user->apellidos); ?></h1>
      <p class="cuenta-correo"><?php echo e($user->correo); ?></p>
      <button class="btn btn-soft mini" type="button" data-open="modal-perfil" style="margin-top:6px">Editar perfil</button>
    </div>
  </div>

  
  <div class="bento cuenta-accesos">
    <a class="tile cuenta-acceso" href="<?php echo e(route('orders.index')); ?>" style="background:#fff;color:var(--ink)"><?php echo $m('receipt'); ?><strong>Pedidos <?php if($pedidosActivos): ?><span class="tag warn"><?php echo e($pedidosActivos); ?> en curso</span><?php endif; ?></strong></a>
    <button class="tile cuenta-acceso" type="button" data-open="modal-ayuda" style="background:#fff;border:0;font:inherit;text-align:left;cursor:pointer"><?php echo $m('headset'); ?><strong>Ayuda</strong></button>
    <a class="tile cuenta-acceso" href="<?php echo e(route('wallet.index')); ?>" style="background:#fff;color:var(--ink)"><?php echo $m('card'); ?><strong>Billetera</strong></a>
  </div>

  <section>
    <div class="section-head"><h2 style="font-size:22px">Beneficios</h2></div>
    <div class="menu">
      <a href="<?php echo e(route('offers.index')); ?>"><?php echo $m('ticket'); ?>Cupones<span class="go"><?php echo $m('chevron'); ?></span></a>
      <a href="<?php echo e(route('favorites.index')); ?>"><?php echo $m('heart'); ?>Favoritos<span class="go"><?php echo $m('chevron'); ?></span></a>
      <a href="<?php echo e(route('reservations.index')); ?>"><?php echo $m('calendar'); ?>Reservaciones<span class="go"><?php echo $m('chevron'); ?></span></a>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Mi cuenta</h2></div>
    <div class="menu">
      <button class="m-item" type="button" data-open="modal-direcciones"><?php echo $m('pin'); ?>Direcciones<span class="go"><?php echo $m('chevron'); ?></span></button>
      <button class="m-item" type="button" data-open="modal-pagos"><?php echo $m('card'); ?>Métodos de pago<span class="go"><?php echo $m('chevron'); ?></span></button>
      <button class="m-item" type="button" data-open="modal-facturacion"><?php echo $m('receipt'); ?>Datos de facturación<span class="go"><?php echo $m('chevron'); ?></span></button>
      <button class="m-item" type="button" data-open="modal-ayuda"><?php echo $m('headset'); ?>Ayuda<span class="go"><?php echo $m('chevron'); ?></span></button>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Ajustes</h2></div>
    <div class="menu"><button class="m-item" type="button" data-open="modal-notificaciones"><?php echo $m('bell'); ?>Notificaciones<span class="go"><?php echo $m('chevron'); ?></span></button></div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Más información</h2></div>
    <div class="menu">
      <?php $__currentLoopData = $legales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$titulo]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="m-item" type="button" data-open="modal-<?php echo e($k); ?>"><?php echo $m($k === 'privacidad' ? 'shield' : ($k === 'terminos' ? 'doc' : 'info')); ?><?php echo e($titulo); ?><span class="go"><?php echo $m('chevron'); ?></span></button>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </section>

  <section class="section" style="display:grid;gap:12px">
    <form action="<?php echo e(route('logout')); ?>" method="POST"><?php echo csrf_field(); ?><button class="btn btn-soft btn-block" style="padding:17px" type="submit"><?php echo $m('logout'); ?> Cerrar sesión</button></form>
    <button class="btn btn-line btn-block" style="padding:17px" type="button" data-open="modal-todas"><?php echo $m('logout'); ?> Cerrar todas las sesiones</button>
  </section>

  
  <div class="modal" hidden id="modal-perfil" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Editar perfil</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <form action="<?php echo e(route('account.profile')); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="two"><div class="field"><label>Nombre</label><input class="input" name="nombres" value="<?php echo e(old('nombres', $user->nombres)); ?>" required maxlength="80"></div>
      <div class="field"><label>Apellido</label><input class="input" name="apellidos" value="<?php echo e(old('apellidos', $user->apellidos)); ?>" required maxlength="80"></div></div>
      <div class="field"><label>Correo</label><input class="input" type="email" name="correo" value="<?php echo e(old('correo', $user->correo)); ?>" required maxlength="120"></div>
      <div class="field"><label>Teléfono</label><input class="input" name="telefono" value="<?php echo e(old('telefono', $user->telefono)); ?>" maxlength="30"></div>
      <button class="btn btn-block" type="submit">Guardar cambios</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-direcciones" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Direcciones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <div class="list" style="margin-bottom:18px">
      <?php $__empty_1 = true; $__currentLoopData = $direcciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="row address-row" style="box-shadow:none"><div class="info"><h3><?php echo e($d->alias); ?> <?php if($d->principal): ?><span class="tag ok">Principal</span><?php endif; ?></h3><span><?php echo e($d->direccion); ?>, <?php echo e($d->ciudad); ?><?php if($d->referencia): ?> · <?php echo e($d->referencia); ?><?php endif; ?></span></div>
          <details class="address-edit"><summary>Editar</summary><form action="<?php echo e(route('account.addresses.update', $d)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="field"><label>Nombre</label><input class="input" name="alias" value="<?php echo e($d->alias); ?>" required maxlength="40"></div>
            <div class="two"><div class="field"><label>Ciudad</label><input class="input" name="ciudad" value="<?php echo e($d->ciudad); ?>" required maxlength="60"></div><div class="field"><label>Dirección</label><input class="input" name="direccion" value="<?php echo e($d->direccion); ?>" required maxlength="255"></div></div>
            <div class="field"><label>Referencia</label><input class="input" name="referencia" value="<?php echo e($d->referencia); ?>" maxlength="120"></div>
            <button class="btn btn-block" type="submit">Guardar dirección</button>
          </form></details>
          <?php if (! ($d->principal)): ?><form action="<?php echo e(route('account.addresses.main', $d)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-soft mini" type="submit">Principal</button></form><?php endif; ?>
          <form action="<?php echo e(route('account.addresses.destroy', $d)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="circle soft" type="submit" aria-label="Eliminar <?php echo e($d->alias); ?>"><?php echo $m('trash'); ?></button></form></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="page-sub">Aún no tienes direcciones guardadas.</p>
      <?php endif; ?>
    </div>
    <form action="<?php echo e(route('account.addresses.store')); ?>" method="POST"><strong style="display:block;margin-bottom:10px">Agregar dirección</strong><?php echo csrf_field(); ?>
      <div class="two"><div class="field"><input class="input" name="alias" placeholder="Nombre (Mi casa)" required maxlength="40"></div><div class="field"><input class="input" name="ciudad" placeholder="Ciudad" value="Bogotá" maxlength="60"></div></div>
      <div class="field"><input class="input" name="direccion" placeholder="Carrera 80 D # 47 - 20" required maxlength="255"></div>
      <div class="field"><input class="input" name="referencia" placeholder="Apto, torre, referencia (opcional)" maxlength="120"></div>
      <button class="btn btn-block" type="submit">Guardar dirección</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-pagos" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Métodos de pago</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <div class="list" style="margin-bottom:18px">
      <?php $__empty_1 = true; $__currentLoopData = $tarjetas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="row" style="box-shadow:none"><span class="circle soft"><?php echo $m('card'); ?></span><div class="info"><h3><?php echo e($t->marca); ?> •••• <?php echo e($t->ultimos4); ?></h3><span>Vence <?php echo e($t->mes_vencimiento && $t->ano_vencimiento ? sprintf('%02d/%04d', $t->mes_vencimiento, $t->ano_vencimiento) : 'no disponible'); ?> <?php if($t->principal): ?> · Principal <?php endif; ?></span></div>
          <?php if($paymentGatewayConfigured): ?><form action="<?php echo e(route('account.cards.destroy', $t)); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="circle soft" type="submit" aria-label="Eliminar método de pago"><?php echo $m('trash'); ?></button></form><?php endif; ?></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="page-sub">No tienes tarjetas guardadas.</p>
      <?php endif; ?>
    </div>
    <?php if($paymentGatewayConfigured): ?>
      <form action="<?php echo e(route('account.cards.store')); ?>" method="POST"><?php echo csrf_field(); ?>
        <p class="page-sub">La tarjeta se registrará en la página segura del proveedor. PANIA no recibe el número completo ni el CVV.</p>
        <button class="btn btn-block" type="submit">Agregar método de pago seguro</button>
      </form>
    <?php else: ?>
      <p class="page-sub">No hay una pasarela de pago configurada. No introduzcas aquí datos de tarjeta; PANIA no almacena números completos ni CVV.</p>
    <?php endif; ?>
  </div></div>

  <div class="modal" hidden id="modal-facturacion" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Datos de facturación</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <form action="<?php echo e(route('account.billing')); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <div class="two"><div class="field"><label>Tipo de documento</label><select class="input" name="tipo_documento"><?php $__currentLoopData = ['CC','CE','NIT','Pasaporte']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $td): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(($facturacion->tipo_documento ?? 'CC') === $td): echo 'selected'; endif; ?>><?php echo e($td); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="field"><label>Número</label><input class="input" name="documento" value="<?php echo e($facturacion->documento ?? ''); ?>" required maxlength="30"></div></div>
      <div class="field"><label>Nombre o razón social</label><input class="input" name="razon_social" value="<?php echo e($facturacion->razon_social ?? $user->nombres.' '.$user->apellidos); ?>" required maxlength="120"></div>
      <div class="field"><label>Correo de facturación</label><input class="input" type="email" name="correo" value="<?php echo e($facturacion->correo ?? $user->correo); ?>" required maxlength="120"></div>
      <div class="field"><label>Dirección</label><input class="input" name="direccion" value="<?php echo e($facturacion->direccion ?? ''); ?>" maxlength="255"></div>
      <button class="btn btn-block" type="submit">Guardar datos</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-notificaciones" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Notificaciones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <form action="<?php echo e(route('account.notifications')); ?>" method="POST"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
      <?php $__currentLoopData = ['notif_pedidos' => 'Estado de mis pedidos', 'notif_reservas' => 'Recordatorios de reservas', 'notif_ofertas' => 'Ofertas y lo recién horneado']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $campo => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="row" style="box-shadow:none;margin-bottom:10px;cursor:pointer"><span class="info"><h3 style="font-size:15px"><?php echo e($label); ?></h3></span>
          <input type="checkbox" name="<?php echo e($campo); ?>" value="1" <?php if($prefs->$campo ?? true): echo 'checked'; endif; ?> style="width:22px;height:22px;accent-color:var(--olive)"></label>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <button class="btn btn-block" type="submit">Guardar</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-ayuda" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Ayuda</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <p>¿Algún problema con un pedido o una reserva? Escríbenos y te ayudamos.</p>
    <a class="btn btn-block" href="<?php echo e(route('contact.index')); ?>">Contactar a DAS</a>
  </div></div>

  <?php $__currentLoopData = $legales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => [$titulo, $texto]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal" hidden id="modal-<?php echo e($k); ?>" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
      <div class="modal-head"><h2><?php echo e($titulo); ?></h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
      <p><?php echo e($texto); ?></p>
    </div></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <div class="modal" hidden id="modal-todas" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Cerrar todas las sesiones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar"><?php echo $m('x'); ?></button></div>
    <p class="page-sub">Cerraremos tu cuenta en todos los dispositivos menos en este. Confirma con tu contraseña.</p>
    <form action="<?php echo e(route('account.logoutAll')); ?>" method="POST"><?php echo csrf_field(); ?>
      <div class="field"><input class="input" type="password" name="password" placeholder="Tu contraseña" required autocomplete="current-password"></div>
      <button class="btn btn-block" type="submit">Cerrar otras sesiones</button>
    </form>
  </div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\client\pages\CuentaCliente.blade.php ENDPATH**/ ?>