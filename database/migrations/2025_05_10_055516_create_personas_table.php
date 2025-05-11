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
        Schema::create('personas', function (Blueprint $table) {
            $table->id(); // Código de persona (Primary Key)
            $table->string('nom_per', 100);
            $table->string('ap_pat_per', 100);
            $table->string('ap_mat_per', 100)->nullable();
            $table->date('fecha_nac_per')->nullable();
            $table->string('lugar_nac_per', 150)->nullable();
            $table->string('genero_per', 10);
            $table->string('carnet_per', 100)->nullable();
            $table->string('estado_civ_per', 50)->nullable();
            $table->string('domicilio_per', 50)->nullable();
            $table->string('regis_civ_per', 50)->nullable();
            $table->string('part_civ_per', 50)->nullable();
            $table->string('lib_civ_per', 50)->nullable();
            
            // Datos de los padres (Opcionales)
            $table->string('nom_pa_per', 100)->nullable();
            $table->string('ap_pat_pad_per', 100)->nullable();
            $table->string('ap_mat_pad_per', 100)->nullable();

            $table->string('nom_mad_per', 100)->nullable();
            $table->string('ap_pat_mad_per', 100)->nullable();
            $table->string('ap_mat_mad_per', 100)->nullable();
            
            $table->string('estado_per', 100)->nullable();
            $table->timestamps(); // Created_at y Updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
