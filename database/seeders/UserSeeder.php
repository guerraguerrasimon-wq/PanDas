<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdminId = DB::table('roles')->where('id', 1)->value('id')
            ?? DB::table('roles')->value('id');

        $rolClienteId = DB::table('roles')->where('id', 2)->value('id')
            ?? $rolAdminId;

        if (! $rolAdminId || ! $rolClienteId) {
            return;
        }

        DB::table('usuarios')->insertOrIgnore([
            [
                'nombre_usuario' => 'admin',
                'nombres' => 'Administrador',
                'apellidos' => 'DAS Panadería',
                'correo' => 'admin@daspanaderia.com',
                'password_hash' => Hash::make('Admin123*'),
                'rol_id' => $rolAdminId,
                'activo' => 1,
                'creado_en' => now(),
                'actualizado_en' => now(),
            ],
            [
                'nombre_usuario' => 'cliente_demo',
                'nombres' => 'Camila',
                'apellidos' => 'Torres',
                'correo' => 'camila@correo.com',
                'password_hash' => Hash::make('Cliente123*'),
                'rol_id' => $rolClienteId,
                'activo' => 1,
                'creado_en' => now(),
                'actualizado_en' => now(),
            ],
        ]);
    }
}