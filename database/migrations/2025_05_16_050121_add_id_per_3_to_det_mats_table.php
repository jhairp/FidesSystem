<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('det_mats', function (Blueprint $table) {
            $table->unsignedBigInteger('id_per_3')->after('id_per_2');
            $table->foreign('id_per_3')->references('id')->on('personas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('det_mats', function (Blueprint $table) {
            //
        });
    }
};
