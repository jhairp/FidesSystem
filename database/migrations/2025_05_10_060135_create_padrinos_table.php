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
        Schema::create('padrinos', function (Blueprint $table) {
            $table->id();
            $table->string('nom_com_pad', 100)->nullable();
            $table->integer('num_pad')->nullable();
            $table->string('genero_pad')->nullable();
            $table->string('carnet_pad')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('padrinos');
    }
};
