<?php

namespace Database\Seeders;

use App\Models\AEO;
use App\Models\Ubigeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AEOSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('aeos')->truncate();
        Schema::enableForeignKeyConstraints();

        $ubigeo = Ubigeo::first();

        if (!$ubigeo) {
            $this->command->error('No existe ubigeo');
            return;
        }

        $aeo = AEO::create([
            'codigo' => 'AEO001',
            'nombre' => 'AEO Ejemplo SAC',
            'tipo' => 'empresa',
            'pais' => 'PE',
            'estado' => 'activo',
            'destacado' => true,

            'email' => 'aeo@example.com',
            'telefono' => '987654321',
            'direccion' => 'Calle Principal 123',
            'ubigeo_id' => $ubigeo->id,

            // REPRESENTANTE
            'representante_nombre' => 'Juan Pérez',
            'representante_tipo_documento' => 'DNI',
            'representante_numero_documento' => '12345678',
            'representante_cargo' => 'Gerente',
            'representante_email' => 'juan@aeo.com',
            'representante_telefono' => '999888777',
            'representante_nacionalidad' => 'Peruana',
            'representante_estado_civil' => 'Soltero',

            'user_id' => 1,
        ]);
    }
}
