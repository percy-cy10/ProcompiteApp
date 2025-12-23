<?php


namespace Database\Seeders;

use App\Models\BienSolicitado;
use App\Models\PlanNegocio;
use Illuminate\Database\Seeder;

class BienSolicitadoSeeder extends Seeder
{
    public function run(): void
    {
        $plan = PlanNegocio::first();

        if ($plan) {
            BienSolicitado::create([
                'nombre' => 'Bien Ejemplo',
                'descripcion' => 'Descripción del bien',
                'plan_negocio_id' => $plan->id,
                'cantidad' => 1,
                'costo_unitario' => 100.00,
                'subtotal' => 100.00,
                'estado' => 'solicitado',
            ]);

        }
    }
}
