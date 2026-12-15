<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamo_entrada', function (Blueprint $table) {
            $table->integer('id_prestamoentrada')->primary();
            $table->integer('id_prestamosalida')->nullable();
            $table->integer('id_area')->nullable();
            $table->integer('id_pers_devuelve_exp')->nullable();
            $table->integer('id_personal_archivo')->nullable();
            $table->dateTime('dtFechaentrada')->nullable();
            $table->string('thoraentrada', 50)->nullable();
            $table->integer('cantidadexped')->nullable();
            $table->integer('statuseliminar')->nullable();

            $table->foreign('id_prestamosalida', 'fk1_prestamo_entrada')
                ->references('intId_prestamosalida')
                ->on('tblPrestamo_Salida');

            $table->foreign('id_area', 'fk2_prestamo_entrada')
                ->references('intId_area')
                ->on('tblArea');

            $table->foreign('id_pers_devuelve_exp', 'fk3_prestamo_entrada')
                ->references('intId_personal')
                ->on('users');

            $table->foreign('id_personal_archivo', 'fk4_prestamo_entrada')
                ->references('intId_personal')
                ->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamo_entrada');
    }
};
