<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aeos', function (Blueprint $table) {
            $table->id();

            // Datos principales
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->string('tipo'); // importador, exportador, etc.
            $table->string('pais', 2)->default('PE');
            $table->string('estado')->default('activo');
            $table->boolean('destacado')->default(false);
            $table->text('descripcion')->nullable();

            // Contacto
            $table->string('email')->nullable();
            $table->string('telefono')->nullable();

            // Ubicación (Perú)
            $table->foreignId('ubigeo_id')->nullable()->constrained('ubigeos');
            $table->text('direccion')->nullable();
            $table->string('referencia')->nullable();

            // Representante legal
            $table->string('representante_nombre');
            $table->string('representante_tipo_documento');
            $table->string('representante_numero_documento');
            $table->string('representante_cargo');
            $table->string('representante_email')->nullable();
            $table->string('representante_telefono')->nullable();
            $table->date('representante_fecha_nacimiento')->nullable();
            $table->string('representante_nacionalidad')->nullable();
            $table->string('representante_estado_civil')->nullable();

            // Logo
            $table->string('logo')->nullable();

            // Auditoría
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['estado', 'pais']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('aeos');
    }
};
