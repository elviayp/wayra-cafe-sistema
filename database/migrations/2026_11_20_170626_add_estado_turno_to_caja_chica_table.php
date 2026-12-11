<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('caja_chica', function (Blueprint $table) {
            $table->dateTime('hora_apertura')->nullable();
            $table->dateTime('hora_cierre')->nullable();
            $table->decimal('monto_inicial', 10, 2)->default(0);
            $table->decimal('monto_final', 10, 2)->nullable();
            $table->string('estado_turno')->default('cerrado');
        });
    }

    public function down(): void
    {
        Schema::table('caja_chica', function (Blueprint $table) {
            $table->dropColumn(['hora_apertura', 'hora_cierre', 'monto_inicial', 'monto_final', 'estado_turno']);
        });
    }
};