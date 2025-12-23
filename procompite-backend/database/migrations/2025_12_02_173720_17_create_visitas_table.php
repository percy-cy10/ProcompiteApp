<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_negocio_id')->constrained('planes_negocio');
            $table->foreignId('aeo_id')->constrained('aeos');
            $table->foreignId('usuario_id')->constrained('users'); // evaluador
            $table->foreignId('tecnico_id')->nullable()->constrained('users'); // técnico
            $table->string('tipo_visita');
            $table->integer('numero_visita');
            $table->dateTime('fecha_programada');
            $table->dateTime('fecha_realizada')->nullable();
            $table->enum('estado', ['programada', 'realizada', 'cancelada', 'postergada']);
            $table->enum('resultado', ['satisfactorio', 'con_observaciones', 'no_satisfactorio', 'pendiente'])->nullable();
            $table->string('ubicacion');
            $table->string('coordenadas')->nullable();
            $table->text('objetivo');
            $table->text('actividades_realizadas');
            $table->text('observaciones')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->string('evidencia_fotografica')->nullable();
            $table->string('reporte_path')->nullable();
            $table->integer('visualizaciones')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
