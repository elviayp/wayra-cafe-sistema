<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Insumo;
use Illuminate\Database\Seeder;

class InsumoSeeder extends Seeder
{
    public function run(): void
    {
        $insumos = [
            // [nombre, categoria, stock_actual, stock_minimo, unidad]
            ['Leche Entera', 'Perecederos / Frescos', 30, 10, 'litros'],
            ['Fresas', 'Perecederos / Frescos', 8, 3, 'kg'],
            ['Maracuyá', 'Perecederos / Frescos', 5, 2, 'kg'],
            ['Café en Grano', 'Insumos Secos', 15, 5, 'kg'],
            ['Matcha en Polvo', 'Insumos Secos', 2, 1, 'kg'],
            ['Chocolate en Polvo', 'Insumos Secos', 4, 2, 'kg'],
            ['Tapioca / Bobas', 'Insumos Secos', 6, 2, 'kg'],
            ['Azúcar', 'Insumos Secos', 20, 5, 'kg'],
            ['Vasos 12oz', 'Desechables', 500, 100, 'unidades'],
            ['Vasos 16oz', 'Desechables', 300, 100, 'unidades'],
            ['Tapas', 'Desechables', 700, 200, 'unidades'],
            ['Sorbetes', 'Desechables', 800, 200, 'unidades'],
            ['Descalcificador', 'Limpieza', 3, 1, 'litros'],
            ['Limpiador de Pisos', 'Limpieza', 5, 2, 'litros'],
        ];

        foreach ($insumos as [$nombre, $cat, $stock, $min, $unidad]) {
            $categoria = Categoria::where('nombre', $cat)->first();
            Insumo::firstOrCreate(
                ['nombre' => $nombre],
                [
                    'categoria_id' => $categoria->id,
                    'stock_actual' => $stock,
                    'stock_minimo' => $min,
                    'unidad_medida' => $unidad,
                ]
            );
        }
    }
}