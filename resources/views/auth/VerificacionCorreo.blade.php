@extends('layouts.LayoutAutenticacion')

@section('title', 'Revisa tu correo · DAS Panadería')
@section('page', 'verify')

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/auth/_RecuperarContrasena.css') }}">
@endpush

@section('content')
<div class="auth-page">
  <aside class="auth-panel" aria-label="Presentación de DAS">
    <div class="img-slot panel-img"><img class="slot-img" src="{{ asset('assets/images/general/registro-panel.jpg') }}" alt=""></div>
    <div class="panel-content">
      <div class="panel-brand"><strong>DAS</strong><span>PANADERÍA</span></div>
      <h2>Un paso más</h2>
      <p>Confirma tu correo para dejar tu cuenta lista y enterarte de lo que sale del horno.</p>
    </div>
  </aside>

  <main class="auth-main">
    <div class="auth-top"><a class="back-link" href="{{ route('home') }}">← Volver al sitio</a></div>
    <section class="auth-card" style="text-align:center">
      <div class="m-hero small"><div class="img-slot"><img class="slot-img" src="{{ asset('assets/images/general/registro-celular.jpg') }}" alt=""></div></div>
      <h1 class="auth-title">Revisa tu correo</h1>
      <p class="auth-sub">
        @if(!empty($correo))Enviamos un enlace de confirmación a <strong>{{ $correo }}</strong>.@else Enviamos un enlace de confirmación a tu correo.@endif
        Ábrelo para activar tu cuenta.
      </p>
      <p class="form-msg" aria-live="polite">{{ session('ok') }}</p>
      <a class="submit" href="{{ route('login') }}" style="text-decoration:none;display:flex;justify-content:center">Ir a iniciar sesión <b class="arrow" aria-hidden="true">→</b></a>
      <p class="switch-line">¿No lo ves? Revisa la carpeta de spam o <a href="{{ route('register') }}">regístrate con otro correo</a>.</p>
    </section>
  </main>
</div>
@endsection
