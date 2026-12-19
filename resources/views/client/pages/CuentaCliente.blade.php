@extends('layouts.LayoutCliente')

@section('title', 'Cuenta · DAS Panadería')
@section('page', 'account')

@php
  $legales = [
    'terminos'   => ['Términos y condiciones', 'Aquí irán los términos y condiciones de uso de DAS Panadería. (Texto pendiente de revisión legal.)'],
    'privacidad' => ['Política de privacidad', 'Aquí irá la política de privacidad y tratamiento de datos personales. (Texto pendiente de revisión legal.)'],
    'relevante'  => ['Información relevante', 'Aquí irá la información relevante para el consumidor: horarios, entregas, cambios y devoluciones. (Texto pendiente.)'],
    'datos'      => ['Autorización para tratamiento de datos', 'Aquí irá el texto de autorización de tratamiento de datos personales. (Texto pendiente de revisión legal.)'],
  ];
  $m = fn ($n) => view('components.Icono', ['n' => $n])->render();
@endphp

@section('content')
  {{-- Cabecera --}}
  <div class="cuenta-perfil">
    <span class="cuenta-avatar">{{ mb_strtoupper(mb_substr($user->nombres, 0, 1)) }}</span>
    <div>
      <h1 class="cuenta-nombre">{{ $user->nombres }} {{ $user->apellidos }}</h1>
      <p class="cuenta-correo">{{ $user->correo }}</p>
      <button class="btn btn-soft mini" type="button" data-open="modal-perfil" style="margin-top:6px">Editar perfil</button>
    </div>
  </div>

  {{-- Accesos --}}
  <div class="bento cuenta-accesos">
    <a class="tile cuenta-acceso" href="{{ route('orders.index') }}" style="background:#fff;color:var(--ink)">{!! $m('receipt') !!}<strong>Pedidos @if($pedidosActivos)<span class="tag warn">{{ $pedidosActivos }} en curso</span>@endif</strong></a>
    <button class="tile cuenta-acceso" type="button" data-open="modal-ayuda" style="background:#fff;border:0;font:inherit;text-align:left;cursor:pointer">{!! $m('headset') !!}<strong>Ayuda</strong></button>
    <a class="tile cuenta-acceso" href="{{ route('wallet.index') }}" style="background:#fff;color:var(--ink)">{!! $m('card') !!}<strong>Billetera</strong></a>
  </div>

  <section>
    <div class="section-head"><h2 style="font-size:22px">Beneficios</h2></div>
    <div class="menu">
      <a href="{{ route('offers.index') }}">{!! $m('ticket') !!}Cupones<span class="go">{!! $m('chevron') !!}</span></a>
      <a href="{{ route('favorites.index') }}">{!! $m('heart') !!}Favoritos<span class="go">{!! $m('chevron') !!}</span></a>
      <a href="{{ route('reservations.index') }}">{!! $m('calendar') !!}Reservaciones<span class="go">{!! $m('chevron') !!}</span></a>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Mi cuenta</h2></div>
    <div class="menu">
      <button class="m-item" type="button" data-open="modal-direcciones">{!! $m('pin') !!}Direcciones<span class="go">{!! $m('chevron') !!}</span></button>
      <button class="m-item" type="button" data-open="modal-pagos">{!! $m('card') !!}Métodos de pago<span class="go">{!! $m('chevron') !!}</span></button>
      <button class="m-item" type="button" data-open="modal-facturacion">{!! $m('receipt') !!}Datos de facturación<span class="go">{!! $m('chevron') !!}</span></button>
      <button class="m-item" type="button" data-open="modal-ayuda">{!! $m('headset') !!}Ayuda<span class="go">{!! $m('chevron') !!}</span></button>
    </div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Ajustes</h2></div>
    <div class="menu"><button class="m-item" type="button" data-open="modal-notificaciones">{!! $m('bell') !!}Notificaciones<span class="go">{!! $m('chevron') !!}</span></button></div>
  </section>

  <section class="section">
    <div class="section-head"><h2 style="font-size:22px">Más información</h2></div>
    <div class="menu">
      @foreach($legales as $k => [$titulo])
        <button class="m-item" type="button" data-open="modal-{{ $k }}">{!! $m($k === 'privacidad' ? 'shield' : ($k === 'terminos' ? 'doc' : 'info')) !!}{{ $titulo }}<span class="go">{!! $m('chevron') !!}</span></button>
      @endforeach
    </div>
  </section>

  <section class="section" style="display:grid;gap:12px">
    <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-soft btn-block" style="padding:17px" type="submit">{!! $m('logout') !!} Cerrar sesión</button></form>
    <button class="btn btn-line btn-block" style="padding:17px" type="button" data-open="modal-todas">{!! $m('logout') !!} Cerrar todas las sesiones</button>
  </section>

  {{-- ========== MODALES ========== --}}
  <div class="modal" hidden id="modal-perfil" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Editar perfil</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <form action="{{ route('account.profile') }}" method="POST">@csrf @method('PUT')
      <div class="two"><div class="field"><label>Nombre</label><input class="input" name="nombres" value="{{ old('nombres', $user->nombres) }}" required maxlength="80"></div>
      <div class="field"><label>Apellido</label><input class="input" name="apellidos" value="{{ old('apellidos', $user->apellidos) }}" required maxlength="80"></div></div>
      <div class="field"><label>Correo</label><input class="input" type="email" name="correo" value="{{ old('correo', $user->correo) }}" required maxlength="120"></div>
      <div class="field"><label>Teléfono</label><input class="input" name="telefono" value="{{ old('telefono', $user->telefono) }}" maxlength="30"></div>
      <button class="btn btn-block" type="submit">Guardar cambios</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-direcciones" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Direcciones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <div class="list" style="margin-bottom:18px">
      @forelse($direcciones as $d)
        <div class="row address-row" style="box-shadow:none"><div class="info"><h3>{{ $d->alias }} @if($d->principal)<span class="tag ok">Principal</span>@endif</h3><span>{{ $d->direccion }}, {{ $d->ciudad }}@if($d->referencia) · {{ $d->referencia }}@endif</span></div>
          <details class="address-edit"><summary>Editar</summary><form action="{{ route('account.addresses.update', $d) }}" method="POST">@csrf @method('PUT')
            <div class="field"><label>Nombre</label><input class="input" name="alias" value="{{ $d->alias }}" required maxlength="40"></div>
            <div class="two"><div class="field"><label>Ciudad</label><input class="input" name="ciudad" value="{{ $d->ciudad }}" required maxlength="60"></div><div class="field"><label>Dirección</label><input class="input" name="direccion" value="{{ $d->direccion }}" required maxlength="255"></div></div>
            <div class="field"><label>Referencia</label><input class="input" name="referencia" value="{{ $d->referencia }}" maxlength="120"></div>
            <button class="btn btn-block" type="submit">Guardar dirección</button>
          </form></details>
          @unless($d->principal)<form action="{{ route('account.addresses.main', $d) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-soft mini" type="submit">Principal</button></form>@endunless
          <form action="{{ route('account.addresses.destroy', $d) }}" method="POST">@csrf @method('DELETE')<button class="circle soft" type="submit" aria-label="Eliminar {{ $d->alias }}">{!! $m('trash') !!}</button></form></div>
      @empty
        <p class="page-sub">Aún no tienes direcciones guardadas.</p>
      @endforelse
    </div>
    <form action="{{ route('account.addresses.store') }}" method="POST"><strong style="display:block;margin-bottom:10px">Agregar dirección</strong>@csrf
      <div class="two"><div class="field"><input class="input" name="alias" placeholder="Nombre (Mi casa)" required maxlength="40"></div><div class="field"><input class="input" name="ciudad" placeholder="Ciudad" value="Bogotá" maxlength="60"></div></div>
      <div class="field"><input class="input" name="direccion" placeholder="Carrera 80 D # 47 - 20" required maxlength="255"></div>
      <div class="field"><input class="input" name="referencia" placeholder="Apto, torre, referencia (opcional)" maxlength="120"></div>
      <button class="btn btn-block" type="submit">Guardar dirección</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-pagos" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Métodos de pago</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <div class="list" style="margin-bottom:18px">
      @forelse($tarjetas as $t)
        <div class="row" style="box-shadow:none"><span class="circle soft">{!! $m('card') !!}</span><div class="info"><h3>{{ $t->marca }} •••• {{ $t->ultimos4 }}</h3><span>Vence {{ $t->mes_vencimiento && $t->ano_vencimiento ? sprintf('%02d/%04d', $t->mes_vencimiento, $t->ano_vencimiento) : 'no disponible' }} @if($t->principal) · Principal @endif</span></div>
          @if($paymentGatewayConfigured)<form action="{{ route('account.cards.destroy', $t) }}" method="POST">@csrf @method('DELETE')<button class="circle soft" type="submit" aria-label="Eliminar método de pago">{!! $m('trash') !!}</button></form>@endif</div>
      @empty
        <p class="page-sub">No tienes tarjetas guardadas.</p>
      @endforelse
    </div>
    @if($paymentGatewayConfigured)
      <form action="{{ route('account.cards.store') }}" method="POST">@csrf
        <p class="page-sub">La tarjeta se registrará en la página segura del proveedor. PANIA no recibe el número completo ni el CVV.</p>
        <button class="btn btn-block" type="submit">Agregar método de pago seguro</button>
      </form>
    @else
      <p class="page-sub">No hay una pasarela de pago configurada. No introduzcas aquí datos de tarjeta; PANIA no almacena números completos ni CVV.</p>
    @endif
  </div></div>

  <div class="modal" hidden id="modal-facturacion" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Datos de facturación</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <form action="{{ route('account.billing') }}" method="POST">@csrf @method('PUT')
      <div class="two"><div class="field"><label>Tipo de documento</label><select class="input" name="tipo_documento">@foreach(['CC','CE','NIT','Pasaporte'] as $td)<option @selected(($facturacion->tipo_documento ?? 'CC') === $td)>{{ $td }}</option>@endforeach</select></div>
        <div class="field"><label>Número</label><input class="input" name="documento" value="{{ $facturacion->documento ?? '' }}" required maxlength="30"></div></div>
      <div class="field"><label>Nombre o razón social</label><input class="input" name="razon_social" value="{{ $facturacion->razon_social ?? $user->nombres.' '.$user->apellidos }}" required maxlength="120"></div>
      <div class="field"><label>Correo de facturación</label><input class="input" type="email" name="correo" value="{{ $facturacion->correo ?? $user->correo }}" required maxlength="120"></div>
      <div class="field"><label>Dirección</label><input class="input" name="direccion" value="{{ $facturacion->direccion ?? '' }}" maxlength="255"></div>
      <button class="btn btn-block" type="submit">Guardar datos</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-notificaciones" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Notificaciones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <form action="{{ route('account.notifications') }}" method="POST">@csrf @method('PUT')
      @foreach(['notif_pedidos' => 'Estado de mis pedidos', 'notif_reservas' => 'Recordatorios de reservas', 'notif_ofertas' => 'Ofertas y lo recién horneado'] as $campo => $label)
        <label class="row" style="box-shadow:none;margin-bottom:10px;cursor:pointer"><span class="info"><h3 style="font-size:15px">{{ $label }}</h3></span>
          <input type="checkbox" name="{{ $campo }}" value="1" @checked($prefs->$campo ?? true) style="width:22px;height:22px;accent-color:var(--olive)"></label>
      @endforeach
      <button class="btn btn-block" type="submit">Guardar</button>
    </form>
  </div></div>

  <div class="modal" hidden id="modal-ayuda" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Ayuda</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <p>¿Algún problema con un pedido o una reserva? Escríbenos y te ayudamos.</p>
    <a class="btn btn-block" href="{{ route('contact.index') }}">Contactar a DAS</a>
  </div></div>

  @foreach($legales as $k => [$titulo, $texto])
    <div class="modal" hidden id="modal-{{ $k }}" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
      <div class="modal-head"><h2>{{ $titulo }}</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
      <p>{{ $texto }}</p>
    </div></div>
  @endforeach

  <div class="modal" hidden id="modal-todas" role="dialog" aria-modal="true" tabindex="-1"><div class="modal-box">
    <div class="modal-head"><h2>Cerrar todas las sesiones</h2><button class="circle soft" data-close type="button" aria-label="Cerrar">{!! $m('x') !!}</button></div>
    <p class="page-sub">Cerraremos tu cuenta en todos los dispositivos menos en este. Confirma con tu contraseña.</p>
    <form action="{{ route('account.logoutAll') }}" method="POST">@csrf
      <div class="field"><input class="input" type="password" name="password" placeholder="Tu contraseña" required autocomplete="current-password"></div>
      <button class="btn btn-block" type="submit">Cerrar otras sesiones</button>
    </form>
  </div></div>
@endsection
