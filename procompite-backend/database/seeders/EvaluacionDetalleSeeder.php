<?php

namespace Database\Seeders;

use App\Models\EvaluacionDetalle;
use App\Models\Evaluacion;
use App\Models\CriterioEvaluacion;
use Illuminate\Database\Seeder;

class EvaluacionDetalleSeeder extends Seeder
{
    public function run(): void
    {
        $evaluacion = Evaluacion::first();
        $criterio = CriterioEvaluacion::first();

        if ($evaluacion && $criterio) {
            EvaluacionDetalle::create([
                'evaluacion_id' => $evaluacion->id,
                'criterio_id' => $criterio->id, // ← CAMBIO CORRECTO
                'puntuacion' => 8.5,
                'observacion' => 'Observación de evaluación',
            ]);
        }
    }
}
