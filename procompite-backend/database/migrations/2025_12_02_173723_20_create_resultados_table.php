<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultados', function (Blueprint $table) {
            $table->id();

            // Relaciones principales
            $table->foreignId('plan_negocio_id')
                  ->constrained('planes_negocio')
                  ->cascadeOnDelete();

            $table->foreignId('evaluacion_id')
                  ->constrained('evaluaciones')
                  ->cascadeOnDelete();

            $table->foreignId('convocatoria_id')
                  ->nullable()
                  ->constrained('convocatorias')
                  ->onDelete('set null');

            $table->foreignId('aeo_id')
                  ->nullable()
                  ->constrained('aeos')
                  ->onDelete('set null');

            // Datos de la evaluación
            $table->decimal('total_puntos', 10, 2);
            $table->decimal('puntaje_maximo', 10, 2)->default(100);
            $table->enum('nivel', ['excelente', 'aprobado', 'regular', 'insuficiente']);

            // Porcentaje de aprobación calculado
            $table->decimal('porcentaje_aprobacion', 5, 2)->nullable();

            // Desglose de puntajes por criterio (JSON)
            $table->json('puntajes_criterios')->nullable();

            // Observaciones y comentarios
            $table->text('observaciones')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->text('fortalezas')->nullable();
            $table->text('debilidades')->nullable();

            // Imagen principal del resultado (gráfico, etc.)
            $table->string('imagen_resultado')->nullable();
            $table->string('imagen_resultado_original_name')->nullable();
            $table->integer('imagen_resultado_size')->nullable();
            $table->string('imagen_resultado_mime_type')->nullable();
            $table->string('imagen_resultado_extension')->nullable();

            // Metadatos
            $table->foreignId('evaluador_id')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('fecha_evaluacion')->nullable();
            $table->boolean('es_final')->default(false);
            $table->boolean('aprobado')->default(false);
            $table->integer('ranking_posicion')->nullable();

            // Campos adicionales
            $table->json('metadata')->nullable();
            $table->integer('vistas')->default(0);
            $table->integer('descargas')->default(0);

            // Índices para mejor performance
            $table->index('nivel');
            $table->index('total_puntos');
            $table->index('convocatoria_id');
            $table->index(['convocatoria_id', 'total_puntos']);
            $table->index(['plan_negocio_id', 'evaluacion_id'], 'resultados_plan_evaluacion_unique')->unique();
            $table->index('aprobado');
            $table->index('es_final');
            $table->index('ranking_posicion');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
