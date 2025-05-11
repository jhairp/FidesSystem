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
        Schema::create('det_pads', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('id_pad_1')->nullable();
            $table->bigInteger('id_sac_3')->nullable();
            $table->foreign('id_pad_1')->references('id')->on('padrinos')->onDelete('cascade');
            $table->foreign('id_sac_3')->references('id')->on('sacramentos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('det_pads');
    }
};
