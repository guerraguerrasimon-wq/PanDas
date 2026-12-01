@extends('layouts.LayoutCliente')

@section('title', 'Catálogo · DAS Panadería')
@section('page', 'catalog')

@section('content')
  <h1 class="page-title">Catálogo</h1>
  <p class="page-sub">Guarda tus favoritos con el corazón y agrégalos al carrito cuando quieras.</p>

  <form class="search" action="{{ route('catalog.index') }}" method="GET" role="search">
    @if($categoriaActiva)<input type="hidden" name="categoria" value="{{ \Illuminate\Support\Str::slug($categoriaActiva->nombre) }}">@endif
    @include('components.Icono', ['n' => 'search'])
    <input type="search" name="q" value="{{ $q }}" placeholder="¿Qué se te antoja hoy?" aria-label="Buscar productos">
    <button class="circle" type="submit" aria-label="Buscar">@include('components.Icono', ['n' => 'arrow'])</button>
  </form>

  <div class="chips">
    <a class="chip {{ !$categoriaActiva ? 'on' : '' }}" href="{{ route('catalog.index') }}">Todo</a>
    @foreach($categorias as $c)
      <a class="chip {{ $categoriaActiva && $categoriaActiva->id === $c->id ? 'on' : '' }}" href="{{ route('catalog.index', ['categoria' => \Illuminate\Support\Str::slug($c->nombre)]) }}">{{ $c->nombre }}</a>
    @endforeach
  </div>

  <div class="grid4">
    @forelse($products as $product)
      @include('components.TarjetaProducto', ['product' => $product, 'favoriteIds' => $favoriteIds, 'modo' => 'cliente'])
    @empty
      <div class="empty" style="grid-column:1/-1"><span class="ico">@include('components.Icono', ['n' => 'search'])</span><h3>No encontramos nada</h3>Prueba con otra búsqueda o categoría.<br><a class="btn" href="{{ route('catalog.index') }}">Ver todo</a></div>
    @endforelse
  </div>
@endsection
