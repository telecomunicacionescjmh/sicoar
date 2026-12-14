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
        Schema::create('privilegios', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_persona')->unsigned();
            $table->foreign('id_persona')->references('id')->on('users');
            $table->foreign('id_catalogo')->references('id')->on('catalogos');
            $table->bigInteger('id_catalogo')->unsigned();
            $table->foreign('id_permisos')->references('id')->on('permisos');
            $table->bigInteger('id_permisos')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privilegios');
    }
};
