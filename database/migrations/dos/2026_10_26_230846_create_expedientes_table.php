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
        Schema::create('expedientes', function (Blueprint $table) {
            $table->id();
            $table->string('vchNo_expediente', 150)->nullable();
            $table->string('vchNombre', 200)->nullable();
            $table->string('vchApaterno', 200)->nullable();
            $table->string('vchAmaterno', 200)->nullable();
            $table->string('vchnombrecompleto', 250)->nullable();
            $table->date('dtfechaingresoarchivo')->nullable();
            $table->bigInteger('intId_pers_ingre_exp')->unsigned();
            $table->foreign('intId_pers_ingre_exp')->references('id')->on('users');
            $table->integer('intId_pers_status')->nullable();            
            $table->date('dtfechastatus')->nullable();
            $table->string('vchestado', 20)->nullable();
            $table->integer('intstatuseliminar')->nullable();
            $table->integer('intnoexpediente')->nullable();
            $table->integer('intaniodelexpediente')->nullable();            
            $table->bigInteger('intstatusdeexpediente')->unsigned();
            $table->foreign('intstatusdeexpediente')->references('id')->on('estatusexpedientes');
            $table->date('fechadecambiostatusexp')->nullable();
            $table->date('fechadecierreexpediente')->nullable();
            $table->string('nombrepers_cierreexpediente', 20)->nullable();
            $table->text('observacionesdecierreexp')->nullable();
            $table->integer('borrado')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expedientes');
    }
};
