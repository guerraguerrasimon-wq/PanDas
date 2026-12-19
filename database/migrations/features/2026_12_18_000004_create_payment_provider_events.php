<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pagos_pedido')) {
            throw new RuntimeException('Payment events require the existing pagos_pedido table.');
        }

        if (Schema::hasTable('eventos_pago_proveedor')) {
            throw new RuntimeException('The payment event table already exists; reconcile it before applying this migration.');
        }

        Schema::create('eventos_pago_proveedor', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('pago_pedido_id');
            $table->char('clave_evento', 64)->unique();
            $table->timestamp('creado_en')->useCurrent();
            $table->foreign('pago_pedido_id')->references('id')->on('pagos_pedido')->restrictOnDelete();
            $table->index(['pago_pedido_id', 'creado_en']);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('eventos_pago_proveedor') && DB::table('eventos_pago_proveedor')->exists()) {
            throw new RuntimeException('Cannot roll back payment events while webhook records exist.');
        }

        Schema::dropIfExists('eventos_pago_proveedor');
    }
};
