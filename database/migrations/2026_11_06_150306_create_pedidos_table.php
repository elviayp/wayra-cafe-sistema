<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->constrained('mesas');
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('estado', ['abierto', 'pagado', 'anulado'])->default('abierto');
            $table->string('metodo_pago')->nullable();
            $table->timestamps();
            $table->collation = 'utf8mb4_general_ci';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};