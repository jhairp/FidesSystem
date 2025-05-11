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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('correo_usu');
            $table->string('contra_usu');
            $table->string('estado_usu')->nullable();
            $table->bigInteger('id_rol_1')->nullable();
            $table->bigInteger('id_mie_1')->nullable();
            $table->foreign('id_rol_1')->references('id')->on('rols')->onDelete('cascade');
            $table->foreign('id_mie_1')->references('id')->on('miembros')->onDelete('cascade');
            $table->timestamps();                                                                                               
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
