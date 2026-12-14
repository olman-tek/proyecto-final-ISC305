<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('habitacion_id')->constrained('habitaciones')->restrictOnDelete();
            $table->string('canal', 20)->default('Directa');
            $table->unsignedInteger('num_huespedes')->default(1);
            $table->date('fecha_entrada');
            $table->date('fecha_salida');
            $table->unsignedInteger('noches');
            $table->decimal('precio_noche', 10, 2);      // precio congelado al reservar
            $table->decimal('total_alojamiento', 10, 2);
            $table->decimal('total_servicios', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('estado', 20)->default('Activa');
            $table->string('observaciones', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservacions');
    }
};
