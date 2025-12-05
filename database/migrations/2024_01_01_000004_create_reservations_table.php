<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Crear tabla de reservas
 * 
 * Define las reservas realizadas por clientes:
 * - user_id: Cliente que realizó la reserva
 * - service_id: Servicio reservado
 * - reservation_date: Fecha de la reserva
 * - start_time y end_time: Horario de la reserva
 * - price: Precio registrado en el momento de la reserva
 * - status: pending, confirmed, completed, cancelled
 * - notes: Notas adicionales (alergias, preferencias, etc.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->decimal('price', 10, 2);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Índices para búsquedas rápidas
            $table->index('user_id');
            $table->index('service_id');
            $table->index('reservation_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
