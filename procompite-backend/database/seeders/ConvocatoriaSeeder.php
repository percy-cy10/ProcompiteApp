<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvocatoriaSeeder extends Seeder
{
    public function run(): void
    {
        // Desactivar FKs temporalmente
        Schema::disableForeignKeyConstraints();

        // Limpiar tabla
        DB::table('convocatorias')->truncate();

        // Activar FKs
        Schema::enableForeignKeyConstraints();

        $convocatorias = [
            [
                'nombre' => 'Convocatoria PROCOMPITE 2024',
                'descripcion' => 'Convocatoria para el desarrollo económico local',
                'fecha_inicio' => now(),
                'fecha_fin' => now()->addMonths(6),
                'estado' => 'publicada',
                'codigo' => 'PROC-2024-001',
                'presupuesto' => 5000000.00,
                'ubigeo_id' => 1,
                'requisitos' => null,
                'documentos_requeridos' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Convocatoria Innovación 2024',
                'descripcion' => 'Convocatoria para proyectos innovadores',
                'fecha_inicio' => now()->addDays(15),
                'fecha_fin' => now()->addMonths(5),
                'estado' => 'borrador',
                'codigo' => 'INN-2024-001',
                'presupuesto' => 3000000.00,
                'ubigeo_id' => 2,
                'requisitos' => null,
                'documentos_requeridos' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Convocatoria Agroexportación 2024',
                'descripcion' => 'Convocatoria para proyectos agroexportadores',
                'fecha_inicio' => now()->addDays(30),
                'fecha_fin' => now()->addMonths(7),
                'estado' => 'publicada',
                'codigo' => 'AGR-2024-001',
                'presupuesto' => 7500000.00,
                'ubigeo_id' => 3,
                'requisitos' => null,
                'documentos_requeridos' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Convocatoria::insert($convocatorias);

        $this->command->info('Convocatorias creadas correctamente ✔');
    }
}
