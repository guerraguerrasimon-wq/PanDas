<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['usuarios', 'pedidos'] as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'id')) {
                throw new RuntimeException("Checkout setup requires the existing {$table}.id column.");
            }
        }

        foreach (['direcciones_cliente', 'metodos_pago_cliente', 'pagos_pedido'] as $table) {
            if (Schema::hasTable($table)) {
                throw new RuntimeException("The {$table} table already exists; reconcile it before applying this migration.");
            }
        }

        Schema::create('direcciones_cliente', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('usuario_id');
            $table->string('alias', 40);
            $table->string('ciudad', 60);
            $table->string('direccion', 255);
            $table->string('referencia', 120)->nullable();
            $table->boolean('principal')->default(false);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('usuario_id')->references('id')->on('usuarios')->restrictOnDelete();
            $table->index(['usuario_id', 'principal']);
        });

        Schema::create('metodos_pago_cliente', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('usuario_id');
            $table->string('proveedor', 32);
            $table->text('referencia_cliente');
            $table->text('referencia_metodo');
            $table->string('marca', 32)->nullable();
            $table->char('ultimos4', 4);
            $table->unsignedTinyInteger('mes_vencimiento')->nullable();
            $table->unsignedSmallInteger('ano_vencimiento')->nullable();
            $table->boolean('principal')->default(false);
            $table->string('estado', 20)->default('ACTIVO');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('usuario_id')->references('id')->on('usuarios')->restrictOnDelete();
            $table->index(['usuario_id', 'estado']);
        });

        Schema::create('pagos_pedido', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pedido_id');
            $table->unsignedInteger('metodo_pago_cliente_id')->nullable();
            $table->string('proveedor', 32)->nullable();
            $table->string('referencia_proveedor', 120)->nullable()->unique();
            $table->string('evento_proveedor_id', 120)->nullable()->unique();
            $table->string('clave_idempotencia', 64)->unique();
            $table->string('metodo', 32);
            $table->string('estado', 20)->default('PENDIENTE');
            $table->decimal('monto', 14, 2);
            $table->char('moneda', 3)->default('COP');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            $table->foreign('pedido_id')->references('id')->on('pedidos')->restrictOnDelete();
            $table->foreign('metodo_pago_cliente_id')->references('id')->on('metodos_pago_cliente')->nullOnDelete();
            $table->index(['pedido_id', 'estado']);
            $table->index(['proveedor', 'estado']);
        });
    }

    public function down(): void
    {
        foreach (['pagos_pedido', 'metodos_pago_cliente', 'direcciones_cliente'] as $table) {
            if (Schema::hasTable($table) && DB::table($table)->exists()) {
                throw new RuntimeException("Cannot roll back {$table} while records exist.");
            }
        }

        Schema::dropIfExists('pagos_pedido');
        Schema::dropIfExists('metodos_pago_cliente');
        Schema::dropIfExists('direcciones_cliente');
    }
};
