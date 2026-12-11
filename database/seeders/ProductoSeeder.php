<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // [nombre, precio, categoria]
            ['Espresso', 6.00, 'Bebida Caliente'],
            ['Latte', 10.00, 'Bebida Caliente'],
            ['Capuchino', 10.00, 'Bebida Caliente'],
            ['Mocaccino', 12.00, 'Bebida Caliente'],
            ['Matcha Latte', 13.00, 'Bebida Caliente'],
            ['Frappé de Fresa', 14.00, 'Bebida Fría'],
            ['Frappé de Maracuyá', 14.00, 'Bebida Fría'],
            ['Iced Latte', 12.00, 'Bebida Fría'],
            ['Bubble Tea', 15.00, 'Bebida Fría'],
            ['Croissant', 7.00, 'Comida'],
            ['Porción de Torta', 9.00, 'Comida'],
            ['Sándwich Club', 15.00, 'Comida'],
        ];

        foreach ($productos as [$nombre, $precio, $cat]) {
            Producto::firstOrCreate(
                ['nombre' => $nombre],
                ['precio' => $precio, 'categoria' => $cat, 'estado' => true]
            );
        }
    }
}