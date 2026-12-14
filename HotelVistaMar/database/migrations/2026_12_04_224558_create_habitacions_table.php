<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 10)->unique();
            $table->string('tipo', 50);
            $table->unsignedInteger('capacidad');
            $table->string('descripcion', 255)->nullable();
            $table->unsignedInteger('piso')->nullable();
            $table->text('observaciones')->nullable();
            $table->decimal('precio_noche', 10, 2);
            $table->string('estado', 20)->default('Disponible');
            $table->time('hora_checkin_estandar')->default('15:00:00');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};
