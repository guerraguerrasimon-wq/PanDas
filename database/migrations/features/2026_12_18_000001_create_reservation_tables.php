<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('usuarios') || ! Schema::hasColumn('usuarios', 'id')) {
            throw new RuntimeException('Reservation setup requires the existing usuarios.id column.');
        }

        if (Schema::hasTable('mesas') || Schema::hasTable('reservaciones')) {
            throw new RuntimeException('Reservation tables already exist; reconcile them before applying this migration.');
        }

        Schema::create('mesas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 40)->unique();
            $table->unsignedInteger('capacidad');
            $table->boolean('activa')->default(true);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->index(['activa', 'capacidad']);
        });

        Schema::create('reservaciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('usuario_id');
            $table->unsignedInteger('mesa_id');
            $table->date('fecha');
            $table->time('hora');
            $table->unsignedSmallInteger('duracion_minutos');
            $table->unsignedTinyInteger('personas');
            $table->string('estado', 20)->default('PENDIENTE');
            $table->string('notas', 255)->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('usuario_id')->references('id')->on('usuarios')->restrictOnDelete();
            $table->foreign('mesa_id')->references('id')->on('mesas')->restrictOnDelete();
            $table->index(['mesa_id', 'fecha', 'estado']);
            $table->index(['usuario_id', 'fecha']);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('reservaciones') && DB::table('reservaciones')->exists()) {
            throw new RuntimeException('Cannot roll back reservations while reservation records exist.');
        }

        if (Schema::hasTable('mesas') && DB::table('mesas')->exists()) {
            throw new RuntimeException('Cannot roll back tables while table records exist.');
        }

        Schema::dropIfExists('reservaciones');
        Schema::dropIfExists('mesas');
    }
};
