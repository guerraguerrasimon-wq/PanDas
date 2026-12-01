{{-- Uso: @include('components.TarjetaProducto', ['product' => $p, 'favoriteIds' => $favoriteIds, 'modo' => 'cliente']) --}}
@php $modo = $modo ?? 'cliente'; $favoriteIds = $favoriteIds ?? []; @endphp
<article class="prod">
<div class="pic">
    @if($product->imagen_url)
    <img src="{{ $product->imagen_url }}" alt="{{ $product->nombre }}" loading="lazy" onerror="this.style.display='none'">
    @else
    @include('components.Icono', ['n' => 'bread'])
    @endif
    @if($product->categoria)<span class="tag glass">{{ $product->categoria->nombre }}</span>@endif
</div>

@if($modo === 'cliente')
    <form class="heart" action="{{ route('favorites.toggle', $product->id) }}" method="POST">
    @csrf
    <button class="circle white {{ in_array($product->id, $favoriteIds) ? 'on' : '' }}" type="submit" aria-label="{{ in_array($product->id, $favoriteIds) ? 'Quitar de favoritos' : 'Guardar en favoritos' }}">@include('components.Icono', ['n' => 'heart'])</button>
    </form>
@endif

<h3>{{ $product->nombre }}</h3>
<p>{{ $product->descripcion ?: 'Recién horneado en nuestro obrador.' }}</p>
<div class="foot">
    <strong>${{ number_format($product->precio_venta, 0, ',', '.') }}</strong>
    @if($modo === 'cliente')
    <form action="{{ route('cart.add', $product->id) }}" method="POST">
        @csrf
        <button class="circle" type="submit" aria-label="Agregar {{ $product->nombre }} al carrito">@include('components.Icono', ['n' => 'plus'])</button>
    </form>
    @else
    <a class="circle" href="{{ route('login') }}" aria-label="Inicia sesión para pedir">@include('components.Icono', ['n' => 'arrow'])</a>
    @endif
</div>
</article>
