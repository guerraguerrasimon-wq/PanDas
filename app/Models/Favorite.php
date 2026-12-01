<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $table = 'favoritos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['usuario_id', 'producto_id'];

    public function user()    { return $this->belongsTo(User::class, 'usuario_id'); }
    public function product() { return $this->belongsTo(Product::class, 'producto_id'); }
}