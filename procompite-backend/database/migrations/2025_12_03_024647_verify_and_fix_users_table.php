<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lista de columnas que deben existir
        $requiredColumns = [
            'tipo' => function($table) {
                $table->string('tipo')->nullable()->after('email');
            },
            'numero_documento' => function($table) {
                $table->string('numero_documento')->nullable()->after('tipo');
            },
            'ubigeo_id' => function($table) {
                $table->unsignedBigInteger('ubigeo_id')->nullable()->after('numero_documento');
            },
            'telefono' => function($table) {
                $table->string('telefono')->nullable()->after('ubigeo_id');
            },
            'estado' => function($table) {
                $table->enum('estado', ['activo', 'inactivo', 'bloqueado'])
                    ->default('activo')
                    ->after('telefono');
            },
        ];

        // Verificar y agregar columnas faltantes
        foreach ($requiredColumns as $columnName => $closure) {
            if (!Schema::hasColumn('users', $columnName)) {
                Schema::table('users', $closure);
            }
        }

        // Verificar foreign key para ubigeo_id
        if (Schema::hasColumn('users', 'ubigeo_id') && Schema::hasTable('ubigeos')) {
            $connection = Schema::getConnection();
            $hasForeignKey = false;

            try {
                if (method_exists($connection, 'getDoctrineSchemaManager')) {
                    $foreignKeys = $connection->getDoctrineSchemaManager()->listTableForeignKeys('users');
                    foreach ($foreignKeys as $foreignKey) {
                        if (in_array('ubigeo_id', $foreignKey->getColumns())) {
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
                            [$dbName, 'users', 'ubigeo_id']
                        );
                        if ($result) {
                            $hasForeignKey = true;
                        }
                    }
                }
            } catch (\Throwable $e) {
                $hasForeignKey = false;
            }

            if (!$hasForeignKey) {
                try {
                    Schema::table('users', function (Blueprint $table) {
                        $table->foreign('ubigeo_id')
                            ->references('id')
                            ->on('ubigeos')
                            ->onDelete('set null');
                    });
                } catch (\Throwable $e) {
                    // ignorar si ya existe
                }
            }
        }
    }

    public function down(): void
    {
        // No hacemos nada en el down para evitar pérdida de datos
    }
};
