<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carrito_items';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['usuario_id', 'producto_id', 'cantidad'];

    public function user()    { return $this->belongsTo(User::class, 'usuario_id'); }
    public function product() { return $this->belongsTo(Product::class, 'producto_id'); }
}
