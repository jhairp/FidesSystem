<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('comprobantes_evento', function (Blueprint $table) {
            $table->dropForeign(['generado_por']);
            $table->foreign('generado_por')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('comprobantes_evento', function (Blueprint $table) {
            $table->dropForeign(['generado_por']);
            $table->foreign('generado_por')->references('id')->on('users')->onDelete('set null');
        });
    }
};
