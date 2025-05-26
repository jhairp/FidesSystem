<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            // Eliminar columnas antiguas
            $table->dropColumn(['nom_eve', 'nom_sol_eve']);

            // Cambiar fecha_eve de datetime a date (requiere dos pasos manuales si hay datos)
            $table->dropColumn('fecha_eve');
            $table->date('fecha_eve')->after('tipo_eve');

            // Agregar columna hora
            $table->time('hora_eve')->after('fecha_eve');

            // Agregar estado y detalle
            $table->string('estado')->default('pendiente')->after('hora_eve'); // puedes usar enum si prefieres
            $table->text('detalle')->nullable()->after('estado');

            // Agregar FK a parroquia
            $table->unsignedBigInteger('id_par_3')->nullable()->after('id_usu_3');
            $table->foreign('id_par_3')->references('id')->on('parroquias')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropColumn(['hora_eve', 'estado', 'detalle']);
            $table->dropForeign(['id_par_3']);
            $table->dropColumn('id_par_3');

            // Restaurar columnas antiguas si necesitas
            $table->string('nom_eve');
            $table->string('nom_sol_eve');

            // Restaurar tipo anterior de fecha_eve
            $table->dropColumn('fecha_eve');
            $table->dateTime('fecha_eve', 0);
        });
    }
};
