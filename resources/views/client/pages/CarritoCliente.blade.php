@extends('layouts.LayoutCliente')

@section('title', 'Carrito · DAS Panadería')
@section('page', 'cart')

@section('content')
<h1 class="page-title">Tu carrito</h1>
<p class="page-sub">Revisa tu pedido y elige dónde recibirlo.</p>

<div class="list">
    @forelse($items as $item)
    @php $p = $item->product; @endphp
    <div class="row">
        <div class="thumb">@include('components.ImagenProducto', ['product' => $p])</div>
        <div class="info"><h3>{{ $p->nombre }}</h3><span>${{ number_format($p->precio_venta, 0, ',', '.') }} c/u</span></div>
        <form action="{{ route('cart.update', $item) }}" method="POST">
        @csrf @method('PATCH')
        <input class="input" style="width:76px;padding:10px 12px;text-align:center" type="number" name="cantidad" min="1" max="{{ max(1, (int) $p->stock_actual) }}" value="{{ $item->cantidad }}" onchange="this.form.submit()" aria-label="Cantidad de {{ $p->nombre }}">
        </form>
        <strong style="min-width:84px;text-align:right">${{ number_format($item->cantidad * $p->precio_venta, 0, ',', '.') }}</strong>
        <form action="{{ route('cart.remove', $item) }}" method="POST">@csrf @method('DELETE')
        <button class="circle soft" type="submit" aria-label="Quitar {{ $p->nombre }}">@include('components.Icono', ['n' => 'x'])</button></form>
    </div>
    @empty
    <div class="empty"><span class="ico">@include('components.Icono', ['n' => 'bag'])</span><h3>Tu carrito está vacío</h3>Agrega algo rico del catálogo.<br><a class="btn" href="{{ route('catalog.index') }}">Explorar catálogo</a></div>
    @endforelse
</div>

@if($items->count())
    <form class="card" style="margin-top:18px" action="{{ route('cart.checkout') }}" method="POST">
      @csrf
      <input type="hidden" name="checkout_key" value="{{ $checkoutKey }}">
      <input type="hidden" name="metodo_pago" value="cash_on_delivery">
      <div class="field">
        <label for="{{ $direcciones->isEmpty() ? 'direccion_texto' : 'direccion_id' }}">Dirección de entrega</label>
        @if($direcciones->isEmpty())
          <input class="input" id="direccion_texto" name="direccion_texto" placeholder="Escribe la dirección de entrega" required maxlength="255">
          <span class="page-sub" style="margin:0;font-size:12px">Puedes guardar direcciones desde tu cuenta.</span>
        @else
          <select class="input" id="direccion_id" name="direccion_id" required>
            @foreach($direcciones as $d)<option value="{{ $d->id }}" @selected($d->principal)>{{ $d->alias }} · {{ $d->direccion }}, {{ $d->ciudad }}</option>@endforeach
          </select>
        @endif
      </div>
      <div class="field">
        <label>Método de pago disponible</label>
        <div class="checkout-payment" role="status">
          <span class="row-ico">@include('components.Icono', ['n' => 'cash'])</span>
          <span><strong>Pago al recibir</strong><small>El pedido se registrará pendiente; no se realizará un cobro en línea.</small></span>
        </div>
      </div>
      <div class="total card dark" style="display:flex;justify-content:space-between;align-items:center;border-radius:var(--r-lg);margin-top:6px">
        <div><span style="opacity:.7;font-size:13px">Total</span><br><strong style="font-size:28px">${{ number_format($total, 0, ',', '.') }}</strong></div>
        <button class="btn btn-white" type="submit">Confirmar pedido @include('components.Icono', ['n' => 'arrow'])</button>
      </div>
      <p class="page-sub" style="margin:12px 4px 0;font-size:12px">El precio y el inventario se vuelven a validar al confirmar.</p>
    </form>
  @endif
@endsection
