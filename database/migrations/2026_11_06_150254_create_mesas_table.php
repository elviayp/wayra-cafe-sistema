<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesas', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->integer('piso');
            $table->enum('estado', ['libre', 'ocupada', 'por_cobrar', 'reservada'])->default('libre');
            $table->timestamps();
            $table->collation = 'utf8mb4_general_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesas');
    }
};