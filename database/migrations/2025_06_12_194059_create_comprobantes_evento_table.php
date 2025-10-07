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
        Schema::create('comprobantes_evento', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_evento');
            $table->string('codigo_comprobante')->unique();
            $table->timestamp('fecha_generado')->useCurrent();
            $table->unsignedBigInteger('generado_por')->nullable();
            $table->enum('estado_pago', ['pendiente', 'pagado', 'rechazado'])->default('pendiente');
            $table->decimal('monto', 10, 2);
            $table->timestamps();

            // Relaciones
            $table->foreign('id_evento')->references('id')->on('eventos')->onDelete('cascade');
            $table->foreign('generado_por')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comprobantes_evento');
    }
};
