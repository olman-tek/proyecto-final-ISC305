<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_fiscal', function (Blueprint $table) {
            $table->id();
            $table->string('razon_social', 100);
            $table->string('rtn', 14);
            $table->string('direccion', 150)->nullable();
            $table->string('cai', 50);
            $table->string('prefijo', 11)->default('000-001-01');
            $table->unsignedInteger('rango_inicial');
            $table->unsignedInteger('rango_final');
            $table->unsignedInteger('siguiente_numero');
            $table->date('fecha_limite');
            $table->boolean('aplica_tasa_turistica')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_fiscal');
    }
};