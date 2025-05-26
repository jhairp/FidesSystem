<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parroquias', function (Blueprint $table) {
            $table->unsignedBigInteger('id_capilla')->nullable()->after('estado_par');
            $table->foreign('id_capilla')->references('id')->on('capillas')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('parroquias', function (Blueprint $table) {
            $table->dropForeign(['id_capilla']);
            $table->dropColumn('id_capilla');
        });
    }
};
