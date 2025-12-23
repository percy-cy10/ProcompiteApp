<?php

namespace Database\Seeders;

use App\Models\Resultado;
use App\Models\Evaluacion;
use App\Models\PlanNegocio;
use App\Models\Convocatoria;
use App\Models\AEO;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ResultadoSeeder extends Seeder
{
    public function run(): void
    {
        // Usar Faker para datos realistas
        $faker = Faker::create('es_ES');

        // Desactivar logs de consultas para mejor performance
        DB::disableQueryLog();

        // Obtener evaluadores (CORREGIDO: buscar por rol 'evaluador')
        $evaluadores = User::role('evaluador')->get();

        // Verificar que hay evaluadores
        if ($evaluadores->isEmpty()) {
            $this->command->warn('⚠️ No hay usuarios con rol "evaluador".');
            $this->command->warn('   Ejecuta primero UserSeeder y asegúrate de crear evaluadores.');

            // Crear un evaluador temporal si no hay
            $evaluadorTemp = User::first();
            if ($evaluadorTemp) {
                $evaluadorTemp->assignRole('evaluador');
                $evaluadores = collect([$evaluadorTemp]);
                $this->command->info('✅ Rol "evaluador" asignado a usuario existente.');
            } else {
                $this->command->error('❌ No hay usuarios en el sistema. Ejecuta UserSeeder primero.');
                return;
            }
        }

        // Obtener otros datos necesarios
        $evaluaciones = Evaluacion::all();
        $planes = PlanNegocio::all();
        $convocatorias = Convocatoria::all();
        $aeos = AEO::all();

        // Verificar si hay datos suficientes
        if ($evaluaciones->isEmpty() || $planes->isEmpty()) {
            $this->command->warn('No hay suficientes datos para crear resultados.');
            $this->command->warn('Ejecuta primero: EvaluacionSeeder y PlanNegocioSeeder');
            return;
        }

        $this->command->info('Creando resultados de evaluación...');
        $bar = $this->command->getOutput()->createProgressBar(30); // Reducido a 30

        // Tipos de nivel y sus puntajes mínimos
        $niveles = [
            'excelente' => ['min' => 90, 'max' => 100],
            'aprobado' => ['min' => 70, 'max' => 89.99],
            'regular' => ['min' => 50, 'max' => 69.99],
            'insuficiente' => ['min' => 0, 'max' => 49.99]
        ];

        $resultados = [];

        for ($i = 1; $i <= 30; $i++) {
            // Seleccionar aleatoriamente
            $plan = $planes->random();
            $evaluacion = $evaluaciones->random();
            $convocatoria = $convocatorias->random();
            $aeo = $aeos->random();
            $evaluador = $evaluadores->random();

            // Determinar nivel aleatorio
            $nivel = array_rand($niveles);
            $rango = $niveles[$nivel];

            // Generar puntaje dentro del rango del nivel
            $totalPuntos = $faker->randomFloat(2, $rango['min'], $rango['max']);

            // Determinar si es aprobado
            $aprobado = in_array($nivel, ['excelente', 'aprobado']);

            // Determinar si es final (aproximadamente 60% de los resultados)
            $esFinal = $faker->boolean(60);

            // Crear resultado con datos básicos

            $resultadoData = [
                'plan_negocio_id' => $plan->id,
                'evaluacion_id' => $evaluacion->id,
                'convocatoria_id' => $convocatoria->id,
                'aeo_id' => $aeo->id,
                'total_puntos' => $totalPuntos,
                'puntaje_maximo' => 100,
                'porcentaje_aprobacion' => $totalPuntos,
                'nivel' => $nivel,
                'observaciones' => $this->generarObservaciones($nivel, $faker),
                'recomendaciones' => $this->generarRecomendaciones($nivel, $faker),
                'fortalezas' => $this->generarFortalezas($faker),
                'debilidades' => $this->generarDebilidades($faker),
                'evaluador_id' => $evaluador->id,
                'fecha_evaluacion' => $faker->dateTimeBetween('-6 months', 'now'),
                'es_final' => $esFinal,
                'aprobado' => $aprobado,
                'ranking_posicion' => $esFinal ? rand(1, 30) : null,
                'metadata' => json_encode([
                    'tiempo_evaluacion' => $faker->numberBetween(30, 180),
                    'version' => '1.0',
                    'comentarios' => $faker->sentence(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ];


            $resultados[] = $resultadoData;

            $bar->advance();

            // Insertar en lotes de 10 para mejor performance
            if (count($resultados) >= 10) {
                Resultado::insert($resultados);
                $resultados = [];
            }
        }

        // Insertar los restantes
        if (!empty($resultados)) {
            Resultado::insert($resultados);
        }

        $bar->finish();
        $this->command->newLine();

        // Actualizar rankings para resultados finales
        $this->actualizarRankings();

        $this->command->info('✅ Resultados creados exitosamente!');
        $this->command->info('📊 Total: ' . Resultado::count() . ' resultados');
        $this->command->info('🏆 Aprobados: ' . Resultado::where('aprobado', true)->count());
        $this->command->info('📈 Finales: ' . Resultado::where('es_final', true)->count());
        $this->command->info('🎯 Excelentes: ' . Resultado::where('nivel', 'excelente')->count());
        $this->command->info('👤 Evaluadores utilizados: ' . $evaluadores->count());
    }

    /**
     * Generar observaciones según el nivel
     */
    private function generarObservaciones(string $nivel, $faker): string
    {
        $observaciones = [
            'excelente' => [
                'El plan de negocio demuestra un alto grado de innovación y viabilidad técnica.',
                'Excelente trabajo en el análisis de mercado y proyecciones financieras.',
                'Proyecto sobresaliente con un impacto social significativo y sostenible.',
            ],
            'aprobado' => [
                'Plan de negocio viable con buenas perspectivas de implementación.',
                'El análisis financiero es sólido, aunque se pueden mejorar algunas proyecciones.',
                'Buena propuesta que cumple con los criterios mínimos requeridos.',
            ],
            'regular' => [
                'El plan requiere ajustes en la parte financiera para ser viable.',
                'Necesita mayor claridad en la estrategia de implementación.',
                'Se requiere profundizar en el análisis de mercado y competencia.',
            ],
            'insuficiente' => [
                'El plan no cumple con los requisitos mínimos establecidos.',
                'Falta de claridad en la propuesta y viabilidad técnica.',
                'Análisis financiero insuficiente y proyecciones poco realistas.',
            ],
        ];

        return $faker->randomElement($observaciones[$nivel]);
    }

    /**
     * Generar recomendaciones según el nivel
     */
    private function generarRecomendaciones(string $nivel, $faker): string
    {
        $recomendaciones = [
            'excelente' => [
                'Considerar escalar el proyecto a nivel regional.',
                'Explorar alianzas estratégicas para acelerar el crecimiento.',
                'Continuar con el desarrollo tecnológico propuesto.',
            ],
            'aprobado' => [
                'Reforzar el plan de marketing digital.',
                'Considerar diversificar las fuentes de financiamiento.',
                'Realizar un estudio de mercado más detallado.',
            ],
            'regular' => [
                'Revisar y ajustar las proyecciones financieras.',
                'Desarrollar un plan de contingencia más robusto.',
                'Mejorar la estrategia de comercialización.',
            ],
            'insuficiente' => [
                'Replantear completamente la propuesta.',
                'Buscar asesoramiento técnico antes de reintentar.',
                'Realizar un estudio de viabilidad más profundo.',
            ],
        ];

        return $faker->randomElement($recomendaciones[$nivel]);
    }

    /**
     * Generar fortalezas del plan
     */
    private function generarFortalezas($faker): string
    {
        $fortalezas = [
            'Equipo con experiencia en el sector.',
            'Innovación tecnológica diferenciadora.',
            'Mercado objetivo bien definido.',
            'Modelo de negocio escalable.',
        ];

        $numFortalezas = rand(2, 3);
        $seleccionadas = $faker->randomElements($fortalezas, $numFortalezas);

        return implode('. ', $seleccionadas) . '.';
    }

    /**
     * Generar debilidades del plan
     */
    private function generarDebilidades($faker): string
    {
        $debilidades = [
            'Dependencia de proveedores clave.',
            'Barreras de entrada altas en el mercado.',
            'Necesidad de inversión inicial significativa.',
            'Falta de experiencia en gestión empresarial.',
        ];

        $numDebilidades = rand(1, 2);
        $seleccionadas = $faker->randomElements($debilidades, $numDebilidades);

        return implode('. ', $seleccionadas) . '.';
    }

    /**
     * Actualizar rankings para convocatorias
     */
    private function actualizarRankings(): void
    {
        $this->command->info('📊 Actualizando rankings...');

        // Obtener convocatorias con resultados finales
        $convocatoriasConResultados = Resultado::select('convocatoria_id')
            ->where('es_final', true)
            ->groupBy('convocatoria_id')
            ->pluck('convocatoria_id');

        foreach ($convocatoriasConResultados as $convocatoriaId) {
            $resultados = Resultado::where('convocatoria_id', $convocatoriaId)
                ->where('es_final', true)
                ->orderBy('total_puntos', 'desc')
                ->orderBy('created_at', 'asc')
                ->get();

            $posicion = 1;
            foreach ($resultados as $resultado) {
                $resultado->update(['ranking_posicion' => $posicion]);
                $posicion++;
            }
        }
    }
}
