<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bienes_solicitados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_negocio_id')->constrained('planes_negocio');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('cantidad');
            $table->decimal('costo_unitario', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->enum('estado', ['solicitado', 'aprobado', 'rechazado'])->default('solicitado');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('bienes_solicitados');
    }
};
