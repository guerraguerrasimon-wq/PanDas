<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'nombre_usuario',
        'nombres',
        'apellidos',
        'correo',
        'password_hash',
        'rol_id',
        'activo',
        'ultimo_acceso',
    ];

    protected $hidden = ['password_hash'];

    /**
     * La columna de contraseña de usuarios tiene un nombre propio en PANIA.
     * Laravel usa este nombre al validar y rehashear credenciales.
     */
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // La tabla usuarios no tiene remember_token
    public function getRememberTokenName()
    {
        return '';
    }

    public function getNameAttribute()
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    public function isAdmin(): bool
    {
        if ((int) $this->rol_id === 1) {
            return true;
        }

        $roleName = \Illuminate\Support\Facades\DB::table('roles')
            ->where('id', $this->rol_id)
            ->value('nombre');

        return str_contains(strtolower((string) $roleName), 'admin');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'usuario_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Carrito::class, 'usuario_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'usuario_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservacion::class, 'usuario_id');
    }

    public function addresses()
    {
        return $this->hasMany(CustomerAddress::class, 'usuario_id');
    }

    public function paymentMethods()
    {
        return $this->hasMany(CustomerPaymentMethod::class, 'usuario_id');
    }
}
