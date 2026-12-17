<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamo_salida_detalle', function (Blueprint $table) {
            $table->integer('id_prestamosalida')->nullable();
            $table->foreign('id_prestamosalida')->references('id_prestamosalida')->on('prestamo_salida');
            $table->unsignedBigInteger('id_expedientes')->nullable();
            $table->foreign('id_expedientes')->references('id')->on('expedientes');
            $table->integer('vchstatus')->nullable();
            $table->integer('statuseliminar')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_salida_detalle');
    }
};
