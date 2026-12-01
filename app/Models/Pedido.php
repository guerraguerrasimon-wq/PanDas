<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'pedidos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['usuario_id', 'estado', 'direccion_entrega', 'total'];

    public function user()  { return $this->belongsTo(User::class, 'usuario_id'); }
    public function items() { return $this->hasMany(OrderItem::class, 'pedido_id'); }
}