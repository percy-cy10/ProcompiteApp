<?php


namespace Database\Seeders;

use App\Models\CriterioEvaluacion;
use App\Models\Etapa;
use Illuminate\Database\Seeder;

class CriterioEvaluacionSeeder extends Seeder
{
    public function run(): void
    {
        $etapa = Etapa::first();

        if ($etapa) {
            CriterioEvaluacion::create([
                'nombre' => 'Criterio 1',
                'descripcion' => 'Descripción del criterio',
                'etapa_id' => $etapa->id,
                'peso' => 0.3,
                'estado' => 'activo',
            ]);
        }
    }
}
