<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamo_salida', function (Blueprint $table) {
            $table->integer('id_prestamosalida')->primary();
            $table->unsignedBigInteger('id_area')->nullable();
            $table->foreign('id_area')->references('id')->on('areas');
            $table->unsignedBigInteger('id_pers_solic_exp')->nullable();
            $table->foreign('id_pers_solic_exp')->references('id')->on('users');
            $table->unsignedBigInteger('id_personal_archivo')->nullable();
            $table->foreign('id_personal_archivo')->references('id')->on('users');
            $table->dateTime('dtFechasalida')->nullable();
            $table->string('thorasalida', 50)->nullable();
            $table->integer('cantidadexped')->nullable();
            $table->string('vchStatus', 20)->nullable();
            $table->integer('statuseliminar')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_salida');
    }
};
