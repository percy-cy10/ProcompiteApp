<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Seeders de roles y permisos (PRIMERO)
            RoleSeeder::class,
            PermissionSeeder::class,
            RolesAndPermissionsSeeder::class,

            // 2. Seeders de usuarios (requiere roles)
            UserSeeder::class,

            // 3. Seeders de datos maestros
            UbigeoSeeder::class,
            CriterioEvaluacionSeeder::class,

            // 4. Seeders de entidades principales
            ConvocatoriaSeeder::class,
            AEOSeeder::class,
            // PlanNegocioSeeder::class,
            EvaluacionSeeder::class,

            // 5. Seeders de resultados y comunicados (dependen de todo lo anterior)
            // ResultadoSeeder::class,
            ComunicadoSeeder::class,

            // 6. Seeders de datos adicionales
            ConfiguracionSeeder::class,

        ]);
    }
}
