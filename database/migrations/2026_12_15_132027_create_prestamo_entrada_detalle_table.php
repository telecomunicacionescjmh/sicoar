<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamo_entrada_detalle', function (Blueprint $table) {
            $table->integer('id_prestamoentrada')->nullable();
            $table->foreign('id_prestamoentrada')->references('id_prestamoentrada')->on('prestamo_entrada');
            $table->unsignedBigInteger('id_expedientes')->nullable();
            $table->foreign('id_expedientes')->references('id')->on('expedientes');
            $table->integer('statuseliminar')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_entrada_detalle');
    }
};
