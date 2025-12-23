<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Verificar si la tabla permissions existe
        if (!DB::getSchemaBuilder()->hasTable('permissions')) {
            $this->command->error('La tabla permissions no existe. Ejecuta primero las migraciones de Spatie.');
            return;
        }

        $permissions = [
            // Convocatorias
            ['name' => 'convocatorias.view', 'description' => 'Ver convocatorias'],
            ['name' => 'convocatorias.create', 'description' => 'Crear convocatorias'],
            ['name' => 'convocatorias.edit', 'description' => 'Editar convocatorias'],
            ['name' => 'convocatorias.delete', 'description' => 'Eliminar convocatorias'],
            ['name' => 'convocatorias.publish', 'description' => 'Publicar convocatorias'],

            // Comunicados
            ['name' => 'comunicados.view', 'description' => 'Ver comunicados'],
            ['name' => 'comunicados.create', 'description' => 'Crear comunicados'],
            ['name' => 'comunicados.edit', 'description' => 'Editar comunicados'],
            ['name' => 'comunicados.delete', 'description' => 'Eliminar comunicados'],
            ['name' => 'comunicados.publish', 'description' => 'Publicar comunicados'],

            // AEOs
            ['name' => 'aeos.view', 'description' => 'Ver AEOs'],
            ['name' => 'aeos.create', 'description' => 'Crear AEOs'],
            ['name' => 'aeos.edit', 'description' => 'Editar AEOs'],
            ['name' => 'aeos.delete', 'description' => 'Eliminar AEOs'],

            // Planes de Negocio
            ['name' => 'planes.view', 'description' => 'Ver planes de negocio'],
            ['name' => 'planes.create', 'description' => 'Crear planes de negocio'],
            ['name' => 'planes.edit', 'description' => 'Editar planes de negocio'],
            ['name' => 'planes.delete', 'description' => 'Eliminar planes de negocio'],
            ['name' => 'planes.evaluate', 'description' => 'Evaluar planes de negocio'],
            ['name' => 'planes.manage', 'description' => 'Gestionar propios planes'],

            // Evaluaciones
            ['name' => 'evaluaciones.view', 'description' => 'Ver evaluaciones'],
            ['name' => 'evaluaciones.create', 'description' => 'Crear evaluaciones'],
            ['name' => 'evaluaciones.edit', 'description' => 'Editar evaluaciones'],

            // Usuarios
            ['name' => 'users.view', 'description' => 'Ver usuarios'],
            ['name' => 'users.create', 'description' => 'Crear usuarios'],
            ['name' => 'users.edit', 'description' => 'Editar usuarios'],
            ['name' => 'users.delete', 'description' => 'Eliminar usuarios'],

            // Roles
            ['name' => 'roles.view', 'description' => 'Ver roles'],
            ['name' => 'roles.create', 'description' => 'Crear roles'],
            ['name' => 'roles.edit', 'description' => 'Editar roles'],
            ['name' => 'roles.delete', 'description' => 'Eliminar roles'],

            // Reportes
            ['name' => 'reportes.view', 'description' => 'Ver reportes'],
            ['name' => 'reportes.generate', 'description' => 'Generar reportes'],

            // Dashboard
            ['name' => 'dashboard.view', 'description' => 'Ver dashboard'],

            // Configuración
            ['name' => 'config.view', 'description' => 'Ver configuración'],
            ['name' => 'config.edit', 'description' => 'Editar configuración'],
        ];

        foreach ($permissions as $perm) {
            // Insertar solo si no existe - CON LA ESTRUCTURA COMPLETA DE SPATIE
            DB::table('permissions')->updateOrInsert(
                ['name' => $perm['name']],
                [
                    'name' => $perm['name'],
                    'guard_name' => 'web', // ¡IMPORTANTE! Esta columna es requerida por Spatie
                    'description' => $perm['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info(count($permissions) . ' permisos creados/actualizados.');
    }
}
