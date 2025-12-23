<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();

            // Datos del archivo
            $table->string('nombre');
            $table->string('nombre_original');
            $table->string('ruta');
            $table->string('tipo'); // imagen, pdf, word, excel
            $table->string('mime_type');
            $table->string('extension');
            $table->integer('tamanio')->nullable();
            $table->text('descripcion')->nullable();

            // Relación polimórfica
            $table->morphs('documentable');

            // Clasificación
            $table->string('categoria')->default('general');
            $table->integer('orden')->default(0);
            $table->json('metadata')->nullable();

            // Usuario
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('convocatoria_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('categoria');
            $table->index('tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
