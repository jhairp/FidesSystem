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
        Schema::create('det_mats', function (Blueprint $table) {
            $table->id();
            $table->string('reg_mat_civ_dma')->nullable();
            $table->string('lug_mat_civ_dma')->nullable();
            $table->date('fec_mat_civ_dma')->nullable();
            $table->string('lib_mat_civ_dma')->nullable();
            $table->string('par_mat_civ_dma')->nullable();
            $table->string('nom_test_1_dma')->nullable();
            $table->string('nom_test_2_dma')->nullable();
            $table->bigInteger('id_per_2')->nullable();
            $table->bigInteger('id_sac_1')->nullable();
            $table->foreign('id_per_2')->references('id')->on('personas')->onDelete('cascade');
            $table->foreign('id_sac_1')->references('id')->on('sacramentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('det_mats');
    }
};
