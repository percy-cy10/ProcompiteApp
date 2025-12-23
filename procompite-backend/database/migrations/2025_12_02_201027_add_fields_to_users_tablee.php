<?php
// database/migrations/2025_12_02_173708_06_add_fields_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar si la tabla users existe
        if (!Schema::hasTable('users')) {
            // Si no existe, crear una básica primero
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // Agregar campos adicionales
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'tipo')) {
                $table->string('tipo')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'numero_documento')) {
                $table->string('numero_documento')->nullable()->after('tipo');
            }

            // Primero crear la columna sin foreign key
            if (!Schema::hasColumn('users', 'ubigeo_id')) {
                $table->unsignedBigInteger('ubigeo_id')->nullable()->after('numero_documento');
            }

            if (!Schema::hasColumn('users', 'telefono')) {
                $table->string('telefono')->nullable()->after('ubigeo_id');
            }

            if (!Schema::hasColumn('users', 'estado')) {
                $table->enum('estado', ['activo', 'inactivo', 'bloqueado'])
                    ->default('activo')
                    ->after('telefono');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Primero eliminar la foreign key si existe
            $foreignKeys = Schema::getConnection()
                ->getDoctrineSchemaManager()
                ->listTableForeignKeys('users');

            foreach ($foreignKeys as $foreignKey) {
                if (in_array('ubigeo_id', $foreignKey->getColumns())) {
                    $table->dropForeign(['ubigeo_id']);
                    break;
                }
            }

            // Luego eliminar las columnas
            $columns = ['tipo', 'numero_documento', 'ubigeo_id', 'telefono', 'estado'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
