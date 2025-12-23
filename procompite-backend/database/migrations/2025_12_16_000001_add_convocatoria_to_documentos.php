<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar si la columna ya existe
        if (!Schema::hasColumn('documentos', 'convocatoria_id')) {
            Schema::table('documentos', function (Blueprint $table) {
                $table->foreignId('convocatoria_id')
                      ->nullable()
                      ->constrained('convocatorias')
                      ->onDelete('set null')
                      ->after('user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documentos', 'convocatoria_id')) {
            Schema::table('documentos', function (Blueprint $table) {
                $table->dropForeignKey(['convocatoria_id']);
                $table->dropColumn('convocatoria_id');
            });
        }
    }
};
