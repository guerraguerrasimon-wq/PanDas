<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPayment extends Model
{
    protected $table = 'pagos_pedido';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'pedido_id',
        'metodo_pago_cliente_id',
        'proveedor',
        'referencia_proveedor',
        'evento_proveedor_id',
        'clave_idempotencia',
        'metodo',
        'estado',
        'monto',
        'moneda',
    ];

    protected $hidden = ['referencia_proveedor', 'evento_proveedor_id', 'clave_idempotencia'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'pedido_id');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(CustomerPaymentMethod::class, 'metodo_pago_cliente_id');
    }
}
