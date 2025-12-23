<?php

namespace Database\Seeders;

use App\Models\Evaluacion;
use App\Models\PlanNegocio;
use App\Models\User;
use Illuminate\Database\Seeder;

class EvaluacionSeeder extends Seeder
{
    public function run(): void
    {
        // Verificar que existan planes y usuarios
        $plan = PlanNegocio::first();
        $evaluador = User::role('evaluador')->first() ?? User::first();

        if ($plan && $evaluador) {
            Evaluacion::create([
                'plan_negocio_id' => 1,
                'user_id' => 1, // NO evaluador_id
                'fecha' => now(),
                'estado' => 'completada',
            ]);

        }
    }
}
