<?php

namespace Database\Seeders;

use App\Models\Mesa;
use Illuminate\Database\Seeder;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        // Piso 1: 8 mesas
        for ($i = 1; $i <= 8; $i++) {
            Mesa::firstOrCreate(
                ['numero' => "Mesa $i"],
                ['piso' => 1, 'estado' => 'libre']
            );
        }

        // Piso 2: 10 mesas (Terraza) - Del 9 al 18
        for ($i = 9; $i <= 18; $i++) {
            Mesa::firstOrCreate(
                ['numero' => "Mesa $i"],
                ['piso' => 2, 'estado' => 'libre']
            );
        }
    }
}