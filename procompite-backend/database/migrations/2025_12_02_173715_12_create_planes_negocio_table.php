<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
Schema::create('planes_negocio', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->text('descripcion')->nullable();
    $table->foreignId('aeo_id')->constrained('aeos');
    $table->foreignId('convocatoria_id')->constrained('convocatorias');
    $table->foreignId('user_id')->constrained('users'); // ← AÑADIR
    $table->enum('estado', ['borrador', 'presentado', 'en_evaluacion', 'aprobado', 'rechazado', 'observado'])->default('borrador');
    $table->decimal('monto_solicitado', 15, 2)->nullable();
    $table->decimal('monto_aprobado', 15, 2)->nullable();
    $table->text('observaciones')->nullable();
    $table->foreignId('etapa_actual_id')->nullable()->constrained('etapas');
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('planes_negocio');
    }
};
