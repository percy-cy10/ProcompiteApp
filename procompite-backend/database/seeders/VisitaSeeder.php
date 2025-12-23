<?php

namespace Database\Seeders;

use App\Models\Visita;
use App\Models\User;
use App\Models\PlanNegocio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitaSeeder extends Seeder
{
    public function run(): void
    {
        $tiposVisita = [
            'diagnostico', 'seguimiento', 'evaluacion',
            'cierre', 'supervision', 'monitoreo'
        ];

        $estadosVisita = [
            'programada', 'realizada', 'cancelada', 'postergada'
        ];

        $resultadosVisita = [
            'satisfactorio', 'con_observaciones', 'no_satisfactorio', 'pendiente'
        ];

        $planes = PlanNegocio::all();
        $usuarios = User::all(); // corregido: NO usar roles inexistentes
        $tecnicos = User::where('tipo', 'tecnico')->get();

        if ($planes->isEmpty() || $usuarios->isEmpty()) {
            return; // no crear visitas sin datos base
        }

        $visitas = [];

        foreach ($planes as $plan) {
            $numVisitas = rand(3, 6);

            for ($i = 1; $i <= $numVisitas; $i++) {

                $fechaProgramada = Carbon::now()
                    ->subMonths(rand(1, 12))
                    ->addDays(rand(1, 30));

                $fechaRealizacion = rand(0, 1)
                    ? $fechaProgramada->copy()->addDays(rand(0, 3))
                    : null;

                $tipo = $tiposVisita[array_rand($tiposVisita)];
                $estado = $estadosVisita[array_rand($estadosVisita)];

                $visitas[] = [
                    'plan_negocio_id' => $plan->id,
                    'aeo_id' => $plan->aeo_id,
                    'usuario_id' => $usuarios->random()->id,
                    'tecnico_id' => $tecnicos->isNotEmpty() ? $tecnicos->random()->id : null,

                    'tipo_visita' => $tipo,
                    'numero_visita' => $i,
                    'fecha_programada' => $fechaProgramada,
                    'fecha_realizada' => $fechaRealizacion,

                    'estado' => $estado,
                    'resultado' => $fechaRealizacion
                        ? $resultadosVisita[array_rand($resultadosVisita)]
                        : null,

                    'ubicacion' => $this->getUbicacionAleatoria(),
                    'coordenadas' => $this->getCoordenadasAleatorias(),

                    'objetivo' => $this->getObjetivoPorTipo($tipo),
                    'actividades_realizadas' => $this->getActividadesPorTipo($tipo),

                    'observaciones' => $this->getObservaciones(),
                    'recomendaciones' => $fechaRealizacion ? $this->getRecomendaciones() : null,

                    'evidencia_fotografica' => $fechaRealizacion ? 'evidencias/' . uniqid() . '.jpg' : null,
                    'reporte_path' => $fechaRealizacion ? 'reportes/' . uniqid() . '.pdf' : null,

                    'visualizaciones' => rand(0, 50),

                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($visitas, 100) as $chunk) {
            DB::table('visitas')->insert($chunk);
        }
    }

    private function getUbicacionAleatoria(): string
    {
        $ubicaciones = [
            'Local del emprendimiento', 'Planta de producción', 'Área de cultivo',
            'Taller', 'Oficina administrativa', 'Punto de venta', 'Almacén'
        ];
        return $ubicaciones[array_rand($ubicaciones)];
    }

    private function getCoordenadasAleatorias(): string
    {
        $lat = -12 + (rand(0, 1000) / 1000 * 10);
        $lng = -77 + (rand(0, 1000) / 1000 * 10);
        return "$lat,$lng";
    }

    private function getObjetivoPorTipo(string $tipo): string
    {
        $objetivos = [
            'diagnostico' => 'Diagnóstico inicial del emprendimiento.',
            'seguimiento' => 'Seguimiento del avance del plan de negocio.',
            'evaluacion' => 'Evaluación de resultados y desempeño del proyecto.',
            'cierre' => 'Evaluación final del proyecto.',
            'supervision' => 'Supervisión del uso de recursos.',
            'monitoreo' => 'Monitoreo de indicadores del proyecto.'
        ];
        return $objetivos[$tipo] ?? 'Visita técnica al proyecto.';
    }

    private function getActividadesPorTipo(string $tipo): string
    {
        $actividades = [
            'diagnostico' =>
                "1. Entrevista inicial\n2. Revisión documental\n3. Observación del entorno",
            'seguimiento' =>
                "1. Verificación de avances\n2. Revisión financiera\n3. Evaluación operativa",
            'evaluacion' =>
                "1. Medición de indicadores\n2. Análisis de resultados\n3. Entrevista con beneficiarios"
        ];
        return $actividades[$tipo] ?? 'Actividades técnicas realizadas.';
    }

    private function getObservaciones(): string
    {
        $obs = [
            'El emprendimiento muestra avances.',
            'Se requieren mejoras en la gestión.',
            'Documentación en orden.',
            'Se evidencian oportunidades de mejora.'
        ];
        return $obs[array_rand($obs)];
    }

    private function getRecomendaciones(): string
    {
        $rec = [
            'Fortalecer la gestión administrativa.',
            'Mejorar la estrategia comercial.',
            'Optimizar procesos productivos.',
            'Implementar control de inventarios.'
        ];
        return $rec[array_rand($rec)];
    }
}
