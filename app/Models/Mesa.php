<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mesa extends Model
{
    protected $table = 'mesas';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['nombre', 'capacidad', 'activa'];

    protected function casts(): array
    {
        return [
            'capacidad' => 'integer',
            'activa' => 'boolean',
        ];
    }

    public function reservaciones(): HasMany
    {
        return $this->hasMany(Reservacion::class, 'mesa_id');
    }
}
