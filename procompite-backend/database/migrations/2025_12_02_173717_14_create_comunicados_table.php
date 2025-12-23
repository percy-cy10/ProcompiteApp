<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comunicados', function (Blueprint $table) {
            $table->id();

            // Información principal
            $table->string('titulo', 200);
            $table->text('contenido');
            $table->text('resumen')->nullable();
            $table->string('categoria', 50)->default('general');

            // Publicación
            $table->dateTime('fecha_publicacion')->nullable();
            $table->enum('estado', ['borrador', 'publicado', 'archivado'])
                  ->default('borrador');

            // Imagen portada
            $table->string('imagen_portada')->nullable();
            $table->string('imagen_portada_original_name')->nullable();
            $table->integer('imagen_portada_size')->nullable();
            $table->string('imagen_portada_mime_type')->nullable();
            $table->string('imagen_portada_extension')->nullable();

            // Extras
            $table->json('tags')->nullable();
            $table->integer('prioridad')->default(0);
            $table->boolean('destacado')->default(false);
            $table->integer('vistas')->default(0);

            // Relaciones
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('convocatoria_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // Índices
            $table->index('estado');
            $table->index('categoria');
            $table->index('fecha_publicacion');
            $table->index(['estado', 'fecha_publicacion']);
            $table->index('destacado');
            $table->index('user_id');
            $table->index('convocatoria_id');

            $table->timestamps();
            $table->softDeletes(); // 👈 deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunicados');
        Schema::dropIfExists('comunicado_documentos');
    }
};
