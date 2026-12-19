<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pagos_pedido')) {
            throw new RuntimeException('Payment webhook setup requires the existing pagos_pedido table.');
        }

        if (Schema::hasColumn('pagos_pedido', 'evento_proveedor_id')) {
            if (! in_array(Schema::getColumnType('pagos_pedido', 'evento_proveedor_id'), ['string', 'varchar'], true)) {
                throw new RuntimeException('The existing provider event id column has an unexpected type.');
            }

            $hasUniqueIndex = collect(Schema::getIndexes('pagos_pedido'))->contains(
                fn (array $index) => $index['unique'] && $index['columns'] === ['evento_proveedor_id']
            );

            if (! $hasUniqueIndex) {
                Schema::table('pagos_pedido', function (Blueprint $table) {
                    $table->unique('evento_proveedor_id');
                });
            }

            return;
        }

        Schema::table('pagos_pedido', function (Blueprint $table) {
            $table->string('evento_proveedor_id', 120)->nullable()->unique();
        });
    }

    public function down(): void
    {
        // The column is part of the base payment schema; never drop it in a partial rollback.
    }
};
