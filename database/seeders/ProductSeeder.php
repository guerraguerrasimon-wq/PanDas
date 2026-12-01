<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaId = DB::table('categorias')->where('nombre', 'Panadería')->value('id')
            ?? DB::table('categorias')->value('id');
        $unidadId = DB::table('unidades_medida')->where('nombre', 'Unidad')->value('id')
            ?? DB::table('unidades_medida')->value('id');

        if (! $categoriaId || ! $unidadId) {
            return;
        }

        $productos = [
            ['nombre' => 'Pan Queso Grande', 'descripcion' => 'Pan grande relleno de queso fresco.', 'imagen' => 'assets/images/products/pan-queso-grande.jpg', 'precio_venta' => 8000.00, 'stock_actual' => 30.000, 'stock_minimo' => 5.000],
            ['nombre' => 'Pan Grande de Coco Miel', 'descripcion' => 'Pan grande dulce con coco y miel.', 'imagen' => 'assets/images/products/pan-grande-coco-miel.jpg', 'precio_venta' => 8500.00, 'stock_actual' => 30.000, 'stock_minimo' => 5.000],
            ['nombre' => 'Pan Hawaiano Grande', 'descripcion' => 'Pan grande especial con piña y queso.', 'imagen' => 'assets/images/products/pan-hawaiano-grande.jpg', 'precio_venta' => 8500.00, 'stock_actual' => 30.000, 'stock_minimo' => 5.000],
            ['nombre' => 'Pan de Coco Pequeño', 'descripcion' => 'Pan tradicional pequeño con coco rallado.', 'imagen' => 'assets/images/products/pan-coco-pequeno.jpg', 'precio_venta' => 1000.00, 'stock_actual' => 50.000, 'stock_minimo' => 10.000],
            ['nombre' => 'Pan Rollo', 'descripcion' => 'Pan rollo tradicional suave y dorado.', 'imagen' => 'assets/images/products/pan-rollo.jpg', 'precio_venta' => 800.00, 'stock_actual' => 60.000, 'stock_minimo' => 10.000],
            ['nombre' => 'Pan Blandito', 'descripcion' => 'Pan blandito fresco de consumo diario.', 'imagen' => 'assets/images/products/pan-blandito.jpg', 'precio_venta' => 800.00, 'stock_actual' => 60.000, 'stock_minimo' => 10.000],
            ['nombre' => 'Pan Hojaldrado', 'descripcion' => 'Pan de masa hojaldrada crocante.', 'imagen' => 'assets/images/products/pan-hojaldrado.jpg', 'precio_venta' => 1200.00, 'stock_actual' => 50.000, 'stock_minimo' => 10.000],
            ['nombre' => 'Pan Calentano', 'descripcion' => 'Pan calentano tradicional.', 'imagen' => 'assets/images/products/pan-calentano.jpg', 'precio_venta' => 1000.00, 'stock_actual' => 50.000, 'stock_minimo' => 10.000],
            ['nombre' => 'Roscón', 'descripcion' => 'Roscón tradicional relleno.', 'imagen' => 'assets/images/products/roscon.jpg', 'precio_venta' => 1500.00, 'stock_actual' => 40.000, 'stock_minimo' => 8.000],
            ['nombre' => 'Pera', 'descripcion' => 'Pan dulce tradicional tipo pera.', 'imagen' => 'assets/images/products/pera.jpg', 'precio_venta' => 1500.00, 'stock_actual' => 40.000, 'stock_minimo' => 8.000],
        ];

        foreach ($productos as $item) {
            $existente = DB::table('productos')->where('nombre', $item['nombre'])->first(['stock_actual']);

            DB::table('productos')->updateOrInsert(
                ['nombre' => $item['nombre']],
                [
                    ...$item,
                    'categoria_id' => $categoriaId,
                    'origen' => 'ELABORADO',
                    'unidad_id' => $unidadId,
                    'stock_actual' => $existente->stock_actual ?? $item['stock_actual'],
                    'disponible' => 1,
                    'activo' => 1,
                ]
            );
        }
    }
}
