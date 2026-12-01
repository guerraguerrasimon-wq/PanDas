<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'productos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'nombre', 'descripcion', 'imagen', 'codigo_barras', 'categoria_id',
        'origen', 'proveedor_id', 'unidad_id', 'precio_venta', 'stock_actual',
        'stock_minimo', 'disponible', 'activo',
    ];

    public function getImagenUrlAttribute()
    {
        $path = $this->getRawOriginal('imagen') ?: $this->getRawOriginal('imagen_url');

        if (! $path) {
            return null;
        }

        return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path);
    }

    public function scopeAvailable($query)
    {
        return $query->where('activo', 1)
                     ->where('disponible', 1)
                     ->where('stock_actual', '>', 0);
    }

    public function categoria()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'producto_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Carrito::class, 'producto_id');
    }
}
