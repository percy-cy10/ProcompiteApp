<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache
        app()['cache']->forget('spatie.permission.cache');

        $this->command->info('🔐 Asignando permisos a roles...');

        // Asignaciones básicas por nombre de permiso
        $assignments = [
            'superadmin' => Permission::all()->pluck('name')->toArray(),

            'admin' => Permission::all()->pluck('name')->toArray(),

            'evaluador' => [
                'convocatorias.view',
                'comunicados.view',
                'planes.view',
                'planes.evaluate',
                'evaluaciones.view',
                'evaluaciones.create',
                'evaluaciones.edit',
                'resultados.view',
                'resultados.create',
                'resultados.edit',
                'dashboard.view',
                'reportes.view',
            ],

            'aeo_admin' => [
                'convocatorias.view',
                'comunicados.view',
                'aeos.view',
                'aeos.create',
                'aeos.edit',
                'aeos.delete',
                'planes.view',
                'planes.create',
                'planes.edit',
                'planes.manage',
                'dashboard.view',
            ],

            'aeo_usuario' => [
                'convocatorias.view',
                'comunicados.view',
                'planes.view',
                'planes.create',
                'planes.manage',
                'dashboard.view',
            ],
        ];

        foreach ($assignments as $roleName => $permissionNames) {
            $role = Role::where('name', $roleName)->first();

            if (!$role) {
                $this->command->warn("Rol '{$roleName}' no encontrado, saltando...");
                continue;
            }

            // Encontrar permisos por nombre
            $permissions = [];
            foreach ($permissionNames as $permissionName) {
                $perm = Permission::where('name', $permissionName)->first();
                if ($perm) {
                    $permissions[] = $perm->id;
                } else {
                    $this->command->warn("Permiso '{$permissionName}' no encontrado");
                }
            }

            // Usar sync sin relación cargada
            $role->permissions()->sync($permissions);
            $this->command->info("✅ Permisos asignados a '{$role->display_name}'");
        }

        $this->command->info('🎉 Asignación completada!');
    }
}
