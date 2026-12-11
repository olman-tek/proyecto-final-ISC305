<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservacion_id')->constrained('reservaciones')->restrictOnDelete();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->string('numero', 20)->nullable()->unique();   // se asigna al emitir
            $table->string('cai', 50)->nullable();                 // se copia al emitir
            $table->string('rtn_emisor', 14)->nullable();
            $table->string('rtn_cliente', 14)->nullable();
            $table->string('nombre_cliente', 125);                 // copia del cliente
            $table->date('fecha_emision')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('isv', 10, 2);
            $table->decimal('tasa_turistica', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('estado', 20)->default('Borrador');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};