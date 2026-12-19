

<?php $__env->startSection('title', 'Pedidos'); ?>
<?php $__env->startSection('subtitle', 'Pedidos hechos desde la web. Cambia el estado para avisar al cliente.'); ?>
<?php $__env->startSection('page', 'pedidos'); ?>

<?php $__env->startSection('content'); ?>
  <?php
    $estados = ['PENDIENTE' => 'Pendiente', 'PREPARANDO' => 'Preparando', 'EN_CAMINO' => 'En camino', 'ENTREGADO' => 'Entregado', 'CANCELADO' => 'Cancelado'];
    $filas = $pedidos->map(function ($o) use ($estados) {
      $allowed = [
        'PENDIENTE' => ['PENDIENTE', 'PREPARANDO', 'CANCELADO'],
        'PREPARANDO' => ['PREPARANDO', 'EN_CAMINO', 'CANCELADO'],
        'EN_CAMINO' => ['EN_CAMINO', 'ENTREGADO'],
        'ENTREGADO' => ['ENTREGADO'],
        'CANCELADO' => ['CANCELADO'],
      ][$o->estado] ?? [$o->estado];
      $opts = '';
      foreach ($allowed as $k) { $opts .= '<option value="'.$k.'"'.($o->estado === $k ? ' selected' : '').'>'.$estados[$k].'</option>'; }
      $form = '<form class="t-actions" method="POST" action="'.route('admin.pedidos.estado', $o->id).'">'.csrf_field().method_field('PATCH').'<select class="input" name="estado" style="padding:8px 12px;width:auto">'.$opts.'</select><button class="btn mini" type="submit">Guardar</button></form>';
      $payment = $o->pago
        ? e($o->pago->estado).' · '.e($o->pago->metodo)
        : 'Sin registro de pago';
      return ['#'.$o->id, e($o->cliente), e($o->direccion_entrega ?: '—'), \Illuminate\Support\Carbon::parse($o->creado_en)->translatedFormat('j M, H:i'), '$'.number_format($o->total, 0, ',', '.'), $payment, $form];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['#', 'Cliente', 'Entrega', 'Fecha', 'Total', 'Pago', 'Estado del pedido'], 'filas' => $filas, 'vacio' => 'Todavía no hay pedidos.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\PedidosAdministrador.blade.php ENDPATH**/ ?>