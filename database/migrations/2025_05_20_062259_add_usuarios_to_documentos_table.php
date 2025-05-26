<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_usu_4')->nullable()->after('id_sacramento');
            $table->unsignedBigInteger('id_usu_5')->nullable()->after('id_usu_4');

            $table->foreign('id_usu_4')->references('id')->on('usuarios')->onDelete('set null');
            $table->foreign('id_usu_5')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropForeign(['id_usu_4']);
            $table->dropForeign(['id_usu_5']);
            $table->dropColumn(['id_usu_4', 'id_usu_5']);
        });
    }
};
