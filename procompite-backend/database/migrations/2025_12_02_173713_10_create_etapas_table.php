<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etapas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('orden');
            $table->enum('estado', ['activa', 'inactiva'])->default('activa');
            $table->foreignId('convocatoria_id')->nullable()->constrained('convocatorias');
            $table->timestamps();
        });
    }

    public function down(): void
{
        Schema::dropIfExists('etapas');
    }
};
