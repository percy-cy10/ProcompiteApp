<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunicados', function (Blueprint $table) {
            // Agregar todas las columnas faltantes
            $columnsToAdd = [
                'resumen' => ['type' => 'text', 'nullable' => true, 'after' => 'contenido'],
                'categoria' => ['type' => 'string', 'default' => 'general', 'after' => 'resumen'],
                'tags' => ['type' => 'json', 'nullable' => true, 'after' => 'convocatoria_id'],
                'prioridad' => ['type' => 'integer', 'default' => 0, 'after' => 'tags'],
                'destacado' => ['type' => 'boolean', 'default' => false, 'after' => 'prioridad'],
                'vistas' => ['type' => 'integer', 'default' => 0, 'after' => 'destacado'],
            ];

            foreach ($columnsToAdd as $column => $config) {
                if (!Schema::hasColumn('comunicados', $column)) {
                    $columnDefinition = $table->{$config['type']}($column);

                    if ($config['nullable'] ?? false) {
                        $columnDefinition->nullable();
                    }

                    if (isset($config['default'])) {
                        $columnDefinition->default($config['default']);
                    }

                    if (isset($config['after'])) {
                        // Laravel no tiene método 'after' directo, pero podemos usar la posición
                        // Simplemente agregamos en el orden correcto
                    }
                }
            }

            // Agregar soft deletes si no existe
            if (!Schema::hasColumn('comunicados', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('comunicados', function (Blueprint $table) {
            // No revertir para no perder datos
            // $table->dropColumn(['resumen', 'categoria', 'tags', 'prioridad', 'destacado', 'vistas', 'deleted_at']);
        });
    }
};
