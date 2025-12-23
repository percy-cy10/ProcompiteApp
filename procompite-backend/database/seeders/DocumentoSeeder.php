<?php

namespace Database\Seeders;

use App\Models\Documento;
use App\Models\PlanNegocio;
use Illuminate\Database\Seeder;

class DocumentoSeeder extends Seeder
{
    public function run(): void
    {
        $plan = PlanNegocio::first();

        if ($plan) {
            Documento::create([
                'nombre' => 'Documento Ejemplo',
                'tipo' => 'pdf',
                'ruta' => 'documentos/ejemplo.pdf',

                // 🔥 Relación polimórfica correcta
                'documentable_id' => $plan->id,
                'documentable_type' => PlanNegocio::class,

                // 'estado' => 'activo',

                // ⚠️ Tu migración exige user_id, por lo tanto:
                'user_id' => 1, // Asegúrate que el usuario 1 exista
            ]);
        }
    }
}
