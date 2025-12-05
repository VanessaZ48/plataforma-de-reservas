<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Crear tabla de horarios
 * 
 * Define los horarios de atención del negocio:
 * - day_of_week: 0 (domingo) a 6 (sábado)
 * - start_time: Hora de apertura
 * - end_time: Hora de cierre
 * - is_available: Si ese día está abierto
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('day_of_week')->unsigned();
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
