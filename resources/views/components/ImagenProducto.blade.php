@php
    $imageUrl = $product->imagen_url ?? null;

    if (! $imageUrl) {
        $imageFiles = [
            'pan-blandito' => 'pan-blandito.jpg',
            'pan-calentano' => 'pan-calentano.jpg',
            'pan-de-coco-pequeno' => 'pan-coco-pequeno.jpg',
            'pan-grande-de-coco-miel' => 'pan-grande-coco-miel.jpg',
            'pan-hawaiano-grande' => 'pan-hawaiano-grande.jpg',
            'pan-hojaldrado' => 'pan-hojaldrado.jpg',
            'pan-queso-grande' => 'pan-queso-grande.jpg',
            'pan-rollo' => 'pan-rollo.jpg',
            'pera' => 'pera.jpg',
            'roscon' => 'roscon.jpg',
        ];
        $imageFile = $imageFiles[\Illuminate\Support\Str::slug($product->nombre)] ?? null;
        $imagePath = $imageFile ? 'assets/images/products/'.$imageFile : null;

        if ($imagePath && is_file(public_path($imagePath))) {
            $imageUrl = asset($imagePath);
        }
    }
@endphp
@if($imageUrl)
    <img src="{{ $imageUrl }}" alt="{{ $product->nombre }}" loading="lazy" @if(!empty($imageClass))class="{{ $imageClass }}"@endif onerror="this.style.display='none'">
@elseif(($fallback ?? 'icon') === 'pan')
    <span class="{{ $imageClass ?? 'prod-thumb' }}" aria-hidden="true">PAN</span>
@else
    @include('components.Icono', ['n' => 'bread'])
@endif
