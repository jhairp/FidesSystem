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
        Schema::create('certificados', function (Blueprint $table) {
            $table->id();
            $table->integer('num_cer');
            $table->string('nom_sol_cer');
            $table->string('tipo_cer');
            $table->dateTime('fecha_cer', precision: 0);
            $table->bigInteger('id_usu_1')->nullable();
            $table->foreign('id_usu_1')->references('id')->on('usuarios')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};
