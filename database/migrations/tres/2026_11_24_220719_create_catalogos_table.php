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
        Schema::create('catalogos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_area')->unsigned();
            $table->foreign('id_area')->references('id')->on('areas');
            $table->string('nombrecatalogo', 100)->nullable();
            $table->string('ruta', 200)->nullable();
            $table->string('icono', 200)->nullable();
            $table->integer('mostrarmenu');
            $table->integer('borrado')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogos');
    }
};
