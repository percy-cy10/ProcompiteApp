<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Nuevos campos correctos
            $table->string('nombre');              // nombres
            $table->string('apellidos');           // apellidos
            $table->string('nombre_completo');     // nombres + apellidos
            $table->string('dni', 15)->unique();   // dni o documento

            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            // Campos adicionales actuales
            $table->string('tipo')->nullable(); // admin, evaluador, tecnico, aeo, etc.
            $table->unsignedBigInteger('ubigeo_id')->nullable();
            $table->string('telefono')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'bloqueado'])->default('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
