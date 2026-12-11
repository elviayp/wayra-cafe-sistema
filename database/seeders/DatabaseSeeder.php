<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador
        User::updateOrCreate(
            ['email' => 'admin@wayracafe.com'],
            [
                'name' => 'Administrador Wayra',
                'password' => Hash::make('Wayra2026!'),
            ]
        );

        // Usuario barista (para pruebas de roles)
        User::updateOrCreate(
            ['email' => 'barista@wayracafe.com'],
            [
                'name' => 'Barista de Turno',
                'password' => Hash::make('Barista2026!'),
            ]
        );

        // Ejecutar seeders en orden
        $this->call([
            CategoriaSeeder::class,
            InsumoSeeder::class,
            ProductoSeeder::class,
            RecetaSeeder::class,
            MesaSeeder::class,
        ]);
    }
}