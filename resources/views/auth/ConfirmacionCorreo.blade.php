@extends('layouts.LayoutAutenticacion')

@section('title', 'Cuenta lista · DAS Panadería')
@section('page', 'confirmation')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/auth/_RecuperarContrasena.css') }}">
@endpush

@section('content')
<div class="auth-page">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="{{ asset('assets/images/general/registro-panel.jpg') }}" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>¡Bienvenido a DAS!</h2>
      <p>Tu cuenta está lista. Ya puedes guardar tus favoritos y hacer tus pedidos.</p>
      <ol class="steps" id="steps">
        <li class="step"><span class="num">1</span>Tus datos</li>
        <li class="step"><span class="num">2</span>Tu contraseña</li>
        <li class="step is-active"><span class="num">3</span>Listo para entrar</li>
      </ol>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="{{ route('home') }}">← Volver al sitio</a></div>
    <section class="auth-card" style="text-align:center">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="{{ asset('assets/images/general/registro-celular.jpg') }}" alt=""></div></div>
      <div class="seg-progress" aria-hidden="true"><i class="on"></i><i class="on"></i><i class="on"></i></div>
      <h1 class="auth-title">¡Tu cuenta está lista!</h1>
      <p class="auth-sub">Gracias por confirmar tu correo. El pan de siempre te está esperando.</p>
      @auth
        <a class="submit" href="{{ route('home') }}" style="text-decoration:none;display:flex;justify-content:center">Ir a mi inicio <b class="arrow" aria-hidden="true">→</b></a>
      @else
        <a class="submit" href="{{ route('login') }}" style="text-decoration:none;display:flex;justify-content:center">Iniciar sesión <b class="arrow" aria-hidden="true">→</b></a>
      @endauth
    </section>
  </main>
</div>
@endsection
