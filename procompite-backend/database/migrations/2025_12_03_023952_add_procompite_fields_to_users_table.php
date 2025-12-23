<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar y agregar cada columna solo si no existe
        Schema::table('comunicados', function (Blueprint $table) {
            // Columna 'resumen'
            if (!Schema::hasColumn('comunicados', 'resumen')) {
                $table->text('resumen')->nullable()->after('contenido');
            }

            // Columna 'categoria'
            if (!Schema::hasColumn('comunicados', 'categoria')) {
                $table->string('categoria')->default('general')->after('resumen');
            }

            // Columna 'imagen_portada'
            if (!Schema::hasColumn('comunicados', 'imagen_portada')) {
                $table->string('imagen_portada')->nullable()->after('estado');
            }

            // Columna 'imagen_portada_original_name'
            if (!Schema::hasColumn('comunicados', 'imagen_portada_original_name')) {
                $table->string('imagen_portada_original_name')->nullable()->after('imagen_portada');
            }

            // Columna 'imagen_portada_size'
            if (!Schema::hasColumn('comunicados', 'imagen_portada_size')) {
                $table->integer('imagen_portada_size')->nullable()->after('imagen_portada_original_name');
            }

            // Columna 'imagen_portada_mime_type'
            if (!Schema::hasColumn('comunicados', 'imagen_portada_mime_type')) {
                $table->string('imagen_portada_mime_type')->nullable()->after('imagen_portada_size');
            }

            // Columna 'imagen_portada_extension'
            if (!Schema::hasColumn('comunicados', 'imagen_portada_extension')) {
                $table->string('imagen_portada_extension')->nullable()->after('imagen_portada_mime_type');
            }

            // Columna 'archivo_adjunto' (si existe archivo adjunto)
            if (!Schema::hasColumn('comunicados', 'archivo_adjunto')) {
                $table->string('archivo_adjunto')->nullable()->after('imagen_portada_extension');
            }

            // Columna 'nombre_archivo'
            if (!Schema::hasColumn('comunicados', 'nombre_archivo')) {
                $table->string('nombre_archivo')->nullable()->after('archivo_adjunto');
            }

            // Columna 'tipo_archivo'
            if (!Schema::hasColumn('comunicados', 'tipo_archivo')) {
                $table->string('tipo_archivo')->nullable()->after('nombre_archivo');
            }

            // Columna 'tamanio_archivo'
            if (!Schema::hasColumn('comunicados', 'tamanio_archivo')) {
                $table->integer('tamanio_archivo')->nullable()->after('tipo_archivo');
            }

            // Columna 'convocatoria_id' (si aplica)
            if (!Schema::hasColumn('comunicados', 'convocatoria_id')) {
                $table->unsignedBigInteger('convocatoria_id')->nullable()->after('user_id');
            }

            // Columna 'tags' (JSON para múltiples etiquetas)
            if (!Schema::hasColumn('comunicados', 'tags')) {
                $table->json('tags')->nullable()->after('convocatoria_id');
            }

            // Columna 'prioridad' (0-10)
            if (!Schema::hasColumn('comunicados', 'prioridad')) {
                $table->integer('prioridad')->default(0)->after('tags');
            }

            // Columna 'destacado' (boolean)
            if (!Schema::hasColumn('comunicados', 'destacado')) {
                $table->boolean('destacado')->default(false)->after('prioridad');
            }

            // Columna 'vistas' (contador)
            if (!Schema::hasColumn('comunicados', 'vistas')) {
                $table->integer('vistas')->default(0)->after('destacado');
            }

            // Soft deletes (si no existe)
            if (!Schema::hasColumn('comunicados', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // Verificar y agregar la foreign key para convocatoria_id si corresponde
        if (Schema::hasTable('convocatorias') && Schema::hasColumn('comunicados', 'convocatoria_id')) {
            $connection = Schema::getConnection();
            $hasForeignKey = false;

            try {
                if (method_exists($connection, 'getDoctrineSchemaManager')) {
                    $foreignKeys = $connection->getDoctrineSchemaManager()->listTableForeignKeys('comunicados');
                    foreach ($foreignKeys as $foreignKey) {
                        if (in_array('convocatoria_id', $foreignKey->getColumns())) {
                            $hasForeignKey = true;
                            break;
                        }
                    }
                } else {
                    // Fallback para MySQL sin DBAL
                    $driver = $connection->getDriverName() ?? 'mysql';
                    if ($driver === 'mysql') {
                        $dbName = $connection->getDatabaseName();
                        $result = $connection->selectOne(
                            'SELECT constraint_name FROM information_schema.key_column_usage WHERE table_schema = ? AND table_name = ? AND column_name = ? LIMIT 1',
                            [$dbName, 'comunicados', 'convocatoria_id']
                        );
                        if ($result) {
                            $hasForeignKey = true;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $hasForeignKey = false;
            }

            // Si no existe la foreign key, intentar agregarla
            if (!$hasForeignKey) {
                try {
                    Schema::table('comunicados', function (Blueprint $table) {
                        $table->foreign('convocatoria_id')
                            ->references('id')
                            ->on('convocatorias')
                            ->onDelete('set null');
                    });
                } catch (\Throwable $e) {
                    // Ignorar error si ya existe o no se puede crear
                }
            }
        }
    }

    public function down(): void
    {
        // NOTA: No eliminamos las columnas automáticamente en el down()
        // para no perder datos. Si necesitas revertir, crea una migración específica.

        // Solo intentamos eliminar la foreign key si existe
        Schema::table('comunicados', function (Blueprint $table) {
            $connection = Schema::getConnection();

            try {
                if (method_exists($connection, 'getDoctrineSchemaManager')) {
                    $foreignKeys = $connection->getDoctrineSchemaManager()->listTableForeignKeys('comunicados');
                    foreach ($foreignKeys as $foreignKey) {
                        if (in_array('convocatoria_id', $foreignKey->getColumns())) {
                            $table->dropForeign(['convocatoria_id']);
                            break;
                        }
                    }
                } else {
                    // Intentar eliminar (si no existe, se captura)
                    try {
                        $table->dropForeign(['convocatoria_id']);
                    } catch (\Throwable $e) {
                        // ignorar
                    }
                }
            } catch (\Throwable $e) {
                // ignorar errores
                try {
                    $table->dropForeign(['convocatoria_id']);
                } catch (\Throwable $e) {
                    // ignorar
                }
            }
        });
    }
};
