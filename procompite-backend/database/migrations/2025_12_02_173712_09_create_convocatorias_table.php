<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->enum('estado', ['borrador', 'publicada', 'cerrada', 'cancelada'])->default('borrador');
            $table->string('codigo')->unique();
            $table->decimal('presupuesto', 15, 2)->nullable();
            $table->foreignId('ubigeo_id')->nullable()->constrained('ubigeos');

            // COLUMNAS FALTANTES:
            $table->json('requisitos')->nullable();
            $table->json('documentos_requeridos')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('convocatorias');
    }
};
