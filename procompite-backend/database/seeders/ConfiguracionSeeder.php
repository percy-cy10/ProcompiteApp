<?php
// database/seeders/ConfiguracionSeeder.php (DEBE SER ASÍ)
namespace Database\Seeders;

use App\Models\Configuracion;
use Illuminate\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        // Eliminar configuraciones existentes para evitar duplicados
        Configuracion::query()->delete();

        $configuraciones = [
            [
                'clave' => 'nombre_sistema',
                'valor' => 'PROCOMPITE',
                'descripcion' => 'Nombre del sistema',
                'tipo' => 'texto',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'logo_sistema',
                'valor' => 'logo.png',
                'descripcion' => 'Logo del sistema',
                'tipo' => 'imagen',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'email_contacto',
                'valor' => 'contacto@procompite.com',
                'descripcion' => 'Email de contacto',
                'tipo' => 'email',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'anio_actual',
                'valor' => '2024',
                'descripcion' => 'Año de la convocatoria actual',
                'tipo' => 'numero',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'estado_convocatorias',
                'valor' => 'activo',
                'descripcion' => 'Estado de recepción de convocatorias',
                'tipo' => 'booleano',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'telefono_contacto',
                'valor' => '+51 123 456 789',
                'descripcion' => 'Teléfono de contacto',
                'tipo' => 'texto',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'direccion_oficina',
                'valor' => 'Av. Ejemplo 123, Lima, Perú',
                'descripcion' => 'Dirección de la oficina',
                'tipo' => 'texto',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'clave' => 'horario_atencion',
                'valor' => 'Lunes a Viernes 8:00 am - 5:00 pm',
                'descripcion' => 'Horario de atención',
                'tipo' => 'texto',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($configuraciones as $config) {
            Configuracion::create($config);
        }

        $this->command->info('Configuraciones del sistema creadas.');
    }
}
