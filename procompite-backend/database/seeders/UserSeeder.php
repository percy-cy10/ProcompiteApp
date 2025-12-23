<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        app()['cache']->forget('spatie.permission.cache');

        $users = [
            [
                'nombre' => 'Super',
                'apellidos' => 'Administrador',
                'email' => 'superadmin@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'interno',
                'dni' => '00000000',
                'estado' => 'activo',
                'role' => 'superadmin'
            ],
            [
                'nombre' => 'Administrador',
                'apellidos' => 'GDR',
                'email' => 'admingdr@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'interno',
                'dni' => '00000001',
                'estado' => 'activo',
                'role' => 'admin_gdr'
            ],
            [
                'nombre' => 'Admin',
                'apellidos' => 'General',
                'email' => 'admin@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'interno',
                'dni' => '00000002',
                'estado' => 'activo',
                'role' => 'admin'
            ],
            [
                'nombre' => 'Evaluador',
                'apellidos' => 'Principal',
                'email' => 'evaluador1@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'externo',
                'dni' => '10000001',
                'estado' => 'activo',
                'role' => 'evaluador'
            ],
            [
                'nombre' => 'Evaluador',
                'apellidos' => 'Secundario',
                'email' => 'evaluador2@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'externo',
                'dni' => '10000002',
                'estado' => 'activo',
                'role' => 'evaluador'
            ],
            [
                'nombre' => 'Evaluador',
                'apellidos' => 'Experto',
                'email' => 'evaluador3@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'externo',
                'dni' => '10000003',
                'estado' => 'activo',
                'role' => 'evaluador'
            ],
            [
                'nombre' => 'AEO',
                'apellidos' => 'Administrador',
                'email' => 'aeo_admin@ejemplo.com',
                'password' => Hash::make('password'),
                'tipo' => 'aeo',
                'dni' => '20000001',
                'estado' => 'activo',
                'role' => 'aeo_admin'
            ],
            [
                'nombre' => 'AEO',
                'apellidos' => 'Usuario',
                'email' => 'aeo_usuario@ejemplo.com',
                'password' => Hash::make('password'),
                'tipo' => 'aeo',
                'dni' => '20000002',
                'estado' => 'activo',
                'role' => 'aeo_usuario'
            ],
            [
                'nombre' => 'Consultor',
                'apellidos' => 'Externo',
                'email' => 'consultor@procompite.com',
                'password' => Hash::make('password'),
                'tipo' => 'externo',
                'dni' => '30000001',
                'estado' => 'activo',
                'role' => 'consultor'
            ],
        ];

        $this->command->info('Creando usuarios...');

        foreach ($users as $data) {

            $role = $data['role'];
            unset($data['role']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            $user->syncRoles([$role]);

            $this->command->info("✔ {$user->email} ({$role}) creado");
        }

        $this->command->info('Usuarios creados correctamente.');
    }
}
