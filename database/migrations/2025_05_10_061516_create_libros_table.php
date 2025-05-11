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
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('num_lib_lib')->nullable();
            $table->string('num_pag_lib')->nullable();
            $table->string('num_par_lib')->nullable();
            $table->bigInteger('id_sac_4')->nullable();
            $table->foreign('id_sac_4')->references('id')->on('sacramentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
