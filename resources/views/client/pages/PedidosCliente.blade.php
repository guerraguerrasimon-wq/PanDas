@extends('layouts.LayoutCliente')

@section('title', 'Mis pedidos · DAS Panadería')
@section('page', 'orders')

@php
  $estados = [
    'PENDIENTE' => ['Pendiente', 'warn'], 'PREPARANDO' => ['Preparando', 'info'], 'EN_CAMINO' => ['En camino', 'info'],
    'ENTREGADO' => ['Entregado', 'ok'], 'CANCELADO' => ['No entregado', 'bad'],
  ];
  $grupos = ['proceso' => ['En proceso', $enProceso], 'entregados' => ['Entregados', $entregados], 'no' => ['No entregados', $noEntregados]];
@endphp

@section('content')
  <a class="btn btn-soft" href="{{ route('account.show') }}" style="margin-bottom:14px">← Cuenta</a>
  <h1 class="page-title">Mis pedidos</h1>

  <div class="chips">
    @foreach($grupos as $key => [$label, $col])
      <button class="chip {{ $loop->first ? 'on' : '' }}" type="button" data-tab-btn="{{ $key }}">{{ $label }} ({{ $col->count() }})</button>
    @endforeach
  </div>

  @foreach($grupos as $key => [$label, $col])
    <div class="list" data-tab="{{ $key }}" @if(!$loop->first) hidden @endif>
      @forelse($col as $o)
        @php $estado = $estados[$o->estado] ?? [ucfirst(strtolower($o->estado)), 'info']; @endphp
        <details class="card">
          <summary style="display:flex;align-items:center;gap:12px;cursor:pointer;list-style:none;flex-wrap:wrap">
            <strong style="font-size:17px">Pedido #{{ $o->id }}</strong>
            <span class="tag {{ $estado[1] }}">{{ $estado[0] }}</span>
            <span class="page-sub" style="margin:0 0 0 auto">{{ $o->creado_en ? $o->creado_en->translatedFormat('j M, H:i') : 'Fecha no disponible' }} · <strong style="color:var(--ink)">${{ number_format($o->total, 0, ',', '.') }}</strong></span>
          </summary>
          <div style="margin-top:14px;display:grid;gap:8px">
            @if($o->pago)
              <div class="page-sub" style="margin:0;font-size:13px">Pago: {{ $o->pago->estado === 'PENDIENTE' ? 'Pendiente para la entrega' : $o->pago->estado }} · {{ $o->pago->metodo === 'cash_on_delivery' ? 'Pago al recibir' : $o->pago->metodo }}</div>
            @endif
            @foreach($o->items as $it)
              <div style="display:flex;justify-content:space-between;font-size:14px"><span>{{ $it->cantidad }} × {{ $it->product->nombre ?? 'Producto' }}</span><span>${{ number_format($it->cantidad * $it->precio_unitario, 0, ',', '.') }}</span></div>
            @endforeach
            @if($o->direccion_entrega)<div class="page-sub" style="margin:6px 0 0;font-size:13px">Entrega en {{ $o->direccion_entrega }}</div>@endif
          </div>
        </details>
      @empty
        <div class="empty"><span class="ico">@include('components.Icono', ['n' => 'receipt'])</span><h3>Nada por aquí</h3>No tienes pedidos en esta lista.</div>
      @endforelse
    </div>
  @endforeach
@endsection
