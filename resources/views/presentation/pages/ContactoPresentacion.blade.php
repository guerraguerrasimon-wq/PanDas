@extends('layouts.LayoutPresentacion')

@section('title', 'Contacto · DAS Panadería')
@section('page', 'contacto')

@section('content')
<main>
  <section class="p-page-hero">
    <div><span class="p-eyebrow">Inicio / Contacto</span><h1>Escríbenos.<br>Te respondemos.</h1></div>
    <div><p class="p-muted">Pedidos grandes, eventos o dudas sobre ingredientes. Cuéntanos y te contestamos pronto.</p></div>
  </section>

<section class="p-section">
    <form class="p-form" action="{{ route('contact.store') }}" method="POST">
    @csrf
    <input class="p-input" name="nombre" value="{{ old('nombre') }}" placeholder="Tu nombre" required maxlength="100" autocomplete="name">
    <input class="p-input" type="email" name="correo" value="{{ old('correo') }}" placeholder="Tu correo" required maxlength="120" autocomplete="email">
    <input class="p-input" name="asunto" value="{{ old('asunto') }}" placeholder="Asunto (opcional)" maxlength="120">
    <textarea class="p-input" name="mensaje" placeholder="¿En qué podemos ayudarte?" required maxlength="2000">{{ old('mensaje') }}</textarea>
    <div><button class="p-btn" type="submit">Enviar mensaje @include('components.Icono', ['n' => 'arrow'])</button></div>
    </form>
</section>
</main>
@endsection
