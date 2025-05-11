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
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();
            $table->string('nom_com')->nullable();
            $table->string('det_com')->nullable();
            $table->string('tip_com')->nullable();
            $table->string('carnet_com')->nullable();
            $table->string('monto_com')->nullable();
            $table->string('monto_lit_com')->nullable();
            $table->string('cel_com')->nullable();
            $table->dateTime('fecha_com', precision: 0);
            $table->bigInteger('id_usu_3')->nullable();
            $table->foreign('id_usu_3')->references('id')->on('usuarios')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
    }
};
