<?php

namespace Database\Seeders;

use App\Models\PlanNegocio;
use App\Models\Convocatoria;
use App\Models\AEO;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlanNegocioSeeder extends Seeder
{
    public function run(): void
    {
        $convocatoria = Convocatoria::first();
        $aeo = AEO::first();
        $usuario = User::first();

        if ($convocatoria && $aeo && $usuario) {
            PlanNegocio::create([
                'nombre' => 'Plan de Negocio Ejemplo',
                'descripcion' => 'Descripción del plan',
                'convocatoria_id' => $convocatoria->id,
                'aeo_id' => $aeo->id,
                'user_id' => $usuario->id,
                'estado' => 'borrador',
            ]);
        }
    }
}
