<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente');
            $table->string('telefono');
            $table->dateTime('fecha_hora');
            $table->integer('cantidad_personas');
            $table->foreignId('mesa_id')->nullable()->constrained('mesas');
            $table->decimal('adelanto', 8, 2)->default(0);
            $table->timestamps();
            $table->collation = 'utf8mb4_general_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};