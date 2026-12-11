<?php

namespace Database\Seeders;

use App\Models\Insumo;
use App\Models\Producto;
use App\Models\Receta;
use Illuminate\Database\Seeder;

class RecetaSeeder extends Seeder
{
    public function run(): void
    {
        // Helper: obtener ID de insumo por nombre
        $insumo = fn($nombre) => Insumo::where('nombre', $nombre)->first()->id;

        $recetas = [
            // PRODUCTO => [insumo => cantidad]
            'Espresso' => [
                'Café en Grano' => 0.018, // 18g
            ],
            'Latte' => [
                'Café en Grano' => 0.018,
                'Leche Entera' => 0.200, // 200ml
            ],
            'Capuchino' => [
                'Café en Grano' => 0.018,
                'Leche Entera' => 0.150,
            ],
            'Mocaccino' => [
                'Café en Grano' => 0.018,
                'Leche Entera' => 0.180,
                'Chocolate en Polvo' => 0.020,
            ],
            'Matcha Latte' => [
                'Matcha en Polvo' => 0.005,
                'Leche Entera' => 0.200,
            ],
            'Frappé de Fresa' => [
                'Fresas' => 0.100,
                'Leche Entera' => 0.150,
                'Azúcar' => 0.020,
                'Vasos 16oz' => 1,
                'Tapas' => 1,
                'Sorbetes' => 1,
            ],
            'Frappé de Maracuyá' => [
                'Maracuyá' => 0.100,
                'Leche Entera' => 0.150,
                'Azúcar' => 0.020,
                'Vasos 16oz' => 1,
                'Tapas' => 1,
                'Sorbetes' => 1,
            ],
            'Iced Latte' => [
                'Café en Grano' => 0.018,
                'Leche Entera' => 0.150,
                'Vasos 16oz' => 1,
                'Tapas' => 1,
                'Sorbetes' => 1,
            ],
            'Bubble Tea' => [
                'Tapioca / Bobas' => 0.050,
                'Leche Entera' => 0.100,
                'Azúcar' => 0.015,
                'Vasos 16oz' => 1,
                'Tapas' => 1,
                'Sorbetes' => 1,
            ],
        ];

        foreach ($recetas as $nombreProducto => $ingredientes) {
            $producto = Producto::where('nombre', $nombreProducto)->first();
            if (!$producto) continue;

            foreach ($ingredientes as $nombreInsumo => $cantidad) {
                Receta::firstOrCreate(
                    [
                        'producto_id' => $producto->id,
                        'insumo_id' => $insumo($nombreInsumo),
                    ],
                    ['cantidad_requerida' => $cantidad]
                );
            }
        }
    }
}