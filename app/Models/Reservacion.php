<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Reservacion extends Model
{
    public const STATE_PENDING = 'PENDIENTE';
    public const STATE_CONFIRMED = 'CONFIRMADA';
    public const STATE_REJECTED = 'RECHAZADA';
    public const STATE_CANCELLED = 'CANCELADA';
    public const STATE_COMPLETED = 'COMPLETADA';

    protected $table = 'reservaciones';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'usuario_id',
        'mesa_id',
        'fecha',
        'hora',
        'duracion_minutos',
        'personas',
        'estado',
        'notas',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date:Y-m-d',
            'personas' => 'integer',
            'duracion_minutos' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->fecha->format('Y-m-d').' '.$this->hora, config('app.timezone'));
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->estado, [self::STATE_PENDING, self::STATE_CONFIRMED], true)
            && $this->startsAt()->isFuture();
    }
}
