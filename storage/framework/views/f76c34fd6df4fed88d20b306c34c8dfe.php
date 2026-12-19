<?php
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
?>
<?php if($imageUrl): ?>
    <img src="<?php echo e($imageUrl); ?>" alt="<?php echo e($product->nombre); ?>" loading="lazy" <?php if(!empty($imageClass)): ?>class="<?php echo e($imageClass); ?>"<?php endif; ?> onerror="this.style.display='none'">
<?php elseif(($fallback ?? 'icon') === 'pan'): ?>
    <span class="<?php echo e($imageClass ?? 'prod-thumb'); ?>" aria-hidden="true">PAN</span>
<?php else: ?>
    <?php echo $__env->make('components.Icono', ['n' => 'bread'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\components\ImagenProducto.blade.php ENDPATH**/ ?>