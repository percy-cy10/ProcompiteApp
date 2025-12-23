<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache
        app()['cache']->forget('spatie.permission.cache');

        $roles = [
            [
                'name' => 'superadmin',
                'display_name' => 'Super Administrador',
                'description' => 'Acceso total al sistema PROCOMPITE',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 100
            ],
            [
                'name' => 'admin_gdr',
                'display_name' => 'Administrador GDR',
                'description' => 'Administrador del Gobierno Regional',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 90
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrador',
                'description' => 'Administrador del sistema',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 80
            ],
            [
                'name' => 'evaluador', // ¡CORREGIDO! De 'evaluator' a 'evaluador'
                'display_name' => 'Evaluador',
                'description' => 'Miembro del comité evaluador',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 60
            ],
            [
                'name' => 'aeo_admin',
                'display_name' => 'Administrador de AEO',
                'description' => 'Administrador de Agencia Ejecutora',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 50
            ],
            [
                'name' => 'aeo_usuario',
                'display_name' => 'Usuario AEO',
                'description' => 'Usuario de Agencia Ejecutora',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 40
            ],
            [
                'name' => 'consultor',
                'display_name' => 'Consultor',
                'description' => 'Consultor externo del sistema',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 30
            ],
            [
                'name' => 'publico',
                'display_name' => 'Público',
                'description' => 'Usuario no autenticado',
                'guard_name' => 'web',
                'is_system' => true,
                'level' => 10
            ]
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }

        $this->command->info('✅ Roles creados correctamente:');
        foreach (Role::all() as $role) {
            $this->command->info("   • {$role->name} ({$role->display_name})");
        }
    }
}
