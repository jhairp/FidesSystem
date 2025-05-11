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
         Schema::create('det_usus', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_mie_2')->nullable();
            $table->bigInteger('id_sac_2')->nullable();
            $table->foreign('id_mie_2')->references('id')->on('miembros')->onDelete('cascade');
            $table->foreign('id_sac_2')->references('id')->on('sacramentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('det_usus');
    }
};
