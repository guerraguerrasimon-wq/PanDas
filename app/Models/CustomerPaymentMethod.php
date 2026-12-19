<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPaymentMethod extends Model
{
    protected $table = 'metodos_pago_cliente';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'usuario_id',
        'proveedor',
        'referencia_cliente',
        'referencia_metodo',
        'marca',
        'ultimos4',
        'mes_vencimiento',
        'ano_vencimiento',
        'principal',
        'estado',
    ];

    protected $hidden = ['referencia_cliente', 'referencia_metodo'];

    protected function casts(): array
    {
        return [
            'referencia_cliente' => 'encrypted',
            'referencia_metodo' => 'encrypted',
            'principal' => 'boolean',
            'mes_vencimiento' => 'integer',
            'ano_vencimiento' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
