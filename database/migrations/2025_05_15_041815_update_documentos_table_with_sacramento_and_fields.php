<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDocumentosTableWithSacramentoAndFields extends Migration
{
    public function up(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            // 1. Eliminar clave foránea y columna antigua
            $table->dropForeign(['id_per_3']);
            $table->dropColumn('id_per_3');

            // 2. Nueva clave foránea
            $table->unsignedBigInteger('id_sacramento')->after('id');
            $table->foreign('id_sacramento')->references('id')->on('sacramentos')->onDelete('cascade');

            // 3. Nuevos atributos
            $table->string('tipo_documento')->after('nom_doc');
            $table->text('descripcion')->nullable()->after('url_doc');
            $table->enum('estado', ['pendiente', 'recibido', 'aprobado', 'rechazado'])->default('pendiente')->after('descripcion');
            $table->date('fecha_entrega')->nullable()->after('estado');
            $table->text('observaciones')->nullable()->after('fecha_entrega');
        });
    }

    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            // Revertir nuevos campos
            $table->dropForeign(['id_sacramento']);
            $table->dropColumn('id_sacramento');

            $table->dropColumn('tipo_documento');
            $table->dropColumn('descripcion');
            $table->dropColumn('estado');
            $table->dropColumn('fecha_entrega');
            $table->dropColumn('observaciones');

            // Restaurar relación con persona
            $table->unsignedBigInteger('id_per_3')->nullable();
            $table->foreign('id_per_3')->references('id')->on('personas')->onDelete('cascade');
        });
    }
}
