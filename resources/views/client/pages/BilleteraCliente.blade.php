@extends('layouts.LayoutCliente')

@section('title', 'Billetera · DAS Panadería')
@section('page', 'wallet')

@section('content')
  <div class="section-head">
    <div><span class="kicker">Pagos</span><h1 class="page-title">Tu billetera</h1></div>
    <a class="btn btn-soft mini" href="{{ route('account.show') }}">Volver a mi cuenta</a>
  </div>
  <p class="page-sub">Consulta únicamente métodos tokenizados y operaciones registradas en PANIA. No existe un saldo almacenado.</p>

  <section class="section" aria-labelledby="wallet-methods">
    <div class="section-head"><h2 id="wallet-methods">Métodos guardados</h2></div>
    <div class="wallet-methods">
      @forelse($methods as $method)
        <article class="wallet-method card">
          <span class="circle soft">@include('components.Icono', ['n' => 'card'])</span>
          <div class="info">
            <h3>{{ $method->marca }} ···· {{ $method->ultimos4 }}</h3>
            <p>{{ $method->proveedor }}@if($method->principal) · Principal @endif
              @if($method->mes_vencimiento && $method->ano_vencimiento)
                · Vence {{ sprintf('%02d/%04d', $method->mes_vencimiento, $method->ano_vencimiento) }}
              @endif
            </p>
          </div>
          @if($paymentGatewayConfigured)
            <form action="{{ route('account.cards.destroy', $method) }}" method="POST">
              @csrf @method('DELETE')
              <button class="btn btn-soft mini" type="submit">Eliminar</button>
            </form>
          @endif
        </article>
      @empty
        <div class="empty"><h3>No tienes métodos de pago guardados</h3>Los métodos solo se guardarán cuando se habilite una pasarela segura.</div>
      @endforelse
    </div>
    @if($paymentGatewayConfigured)
      <form class="wallet-setup" action="{{ route('account.cards.store') }}" method="POST">
        @csrf
        <button class="btn" type="submit">Agregar método de pago seguro</button>
      </form>
    @else
      <p class="wallet-notice" role="status">Pasarela no configurada. No introduzcas números de tarjeta ni CVV en PANIA.</p>
    @endif
  </section>

  <section class="section" aria-labelledby="wallet-history">
    <div class="section-head"><h2 id="wallet-history">Historial de pagos</h2></div>
    <div class="wallet-history">
      @forelse($payments as $payment)
        @php
          $paymentStates = [
            'PENDIENTE' => 'Pendiente',
            'PROCESANDO' => 'Procesando',
            'APROBADO' => 'Aprobado',
            'RECHAZADO' => 'Rechazado',
            'CANCELADO' => 'Cancelado',
            'REEMBOLSADO' => 'Reembolsado',
          ];
          $methodLabels = ['cash_on_delivery' => 'Pago al recibir'];
        @endphp
        <article class="wallet-payment card">
          <span class="circle soft">@include('components.Icono', ['n' => 'receipt'])</span>
          <div class="info">
            <h3>Pedido #{{ $payment->pedido_id }}</h3>
            <p>{{ \Illuminate\Support\Carbon::parse($payment->creado_en)->format('d/m/Y H:i') }}
              · {{ $methodLabels[$payment->metodo] ?? $payment->metodo }}
              · {{ $paymentStates[$payment->estado] ?? $payment->estado }}
            </p>
            @if($payment->referencia_proveedor)
              <small>Referencia: {{ $payment->referencia_proveedor }}</small>
            @endif
          </div>
          <strong>{{ $payment->moneda }} {{ number_format($payment->monto, 2, ',', '.') }}</strong>
        </article>
      @empty
        <div class="empty"><h3>Aún no hay operaciones</h3>El historial aparecerá cuando PANIA registre pagos reales.</div>
      @endforelse
    </div>
  </section>
@endsection
