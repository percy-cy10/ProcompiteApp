<?php


namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseController; 
use App\Models\Resultado;
use App\Models\Comunicado;
use App\Http\Requests\StoreResultadoRequest;
use App\Http\Requests\UpdateResultadoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ResultadoController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Resultado::with([
                'planNegocio:id,titulo,aeo_id,convocatoria_id',
                'planNegocio.aeo:id,nombre',
                'planNegocio.convocatoria:id,titulo',
                'evaluacion:id,nombre',
                'evaluador:id,nombre',
                'convocatoria:id,titulo',
                'aeo:id,nombre'
            ]);

            // Filtros
            $this->applyFilters($query, $request);

            // Ordenamiento
            $this->applySorting($query, $request);

            // Paginación
            $perPage = $request->get('per_page', 15);
            $resultados = $query->paginate($perPage);

            // Estadísticas
            $stats = [
                'total' => Resultado::count(),
                'aprobados' => Resultado::aprobados()->count(),
                'finales' => Resultado::finales()->count(),
                'promedio_puntaje' => round(Resultado::avg('total_puntos') ?? 0, 2),
                'maximo_puntaje' => Resultado::max('total_puntos') ?? 0,
            ];

            return response()->json([
                'success' => true,
                'data' => $resultados,
                'stats' => $stats,
                'filters' => $request->only(['convocatoria_id', 'aeo_id', 'nivel', 'es_final'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener resultados',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Aplicar filtros a la consulta
     */
    private function applyFilters($query, Request $request)
    {
        // Filtro por convocatoria
        if ($request->has('convocatoria_id')) {
            $query->where('convocatoria_id', $request->convocatoria_id);
        }

        // Filtro por AEO
        if ($request->has('aeo_id')) {
            $query->where('aeo_id', $request->aeo_id);
        }

        // Filtro por nivel
        if ($request->has('nivel')) {
            $query->where('nivel', $request->nivel);
        }

        // Filtro por estado final
        if ($request->has('es_final')) {
            $query->where('es_final', filter_var($request->es_final, FILTER_VALIDATE_BOOLEAN));
        }

        // Filtro por aprobado
        if ($request->has('aprobado')) {
            $query->where('aprobado', filter_var($request->aprobado, FILTER_VALIDATE_BOOLEAN));
        }

        // Filtro por evaluador
        if ($request->has('evaluador_id')) {
            $query->where('evaluador_id', $request->evaluador_id);
        }

        // Filtro por fechas
        if ($request->has('fecha_desde')) {
            $query->whereDate('fecha_evaluacion', '>=', $request->fecha_desde);
        }

        if ($request->has('fecha_hasta')) {
            $query->whereDate('fecha_evaluacion', '<=', $request->fecha_hasta);
        }

        // Filtro por rango de puntaje
        if ($request->has('puntaje_min')) {
            $query->where('total_puntos', '>=', $request->puntaje_min);
        }

        if ($request->has('puntaje_max')) {
            $query->where('total_puntos', '<=', $request->puntaje_max);
        }
    }

    /**
     * Aplicar ordenamiento a la consulta
     */
    private function applySorting($query, Request $request)
    {
        $sortBy = $request->get('sort_by', 'total_puntos');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = [
            'total_puntos',
            'fecha_evaluacion',
            'created_at',
            'ranking_posicion'
        ];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'total_puntos';
        }

        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query->orderBy($sortBy, $sortOrder);
    }

    /**
     * Obtener resultados públicos
     */
    public function publicos(Request $request)
    {
        try {
            $query = Resultado::with([
                'planNegocio:id,titulo',
                'planNegocio.convocatoria:id,titulo',
                'aeo:id,nombre'
            ])
            ->finales()
            ->aprobados()
            ->orderBy('total_puntos', 'desc');

            // Filtro por convocatoria
            if ($request->has('convocatoria_id')) {
                $query->where('convocatoria_id', $request->convocatoria_id);
            }

            $perPage = $request->get('per_page', 10);
            $resultados = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $resultados,
                'convocatorias' => \App\Models\Convocatoria::whereHas('resultados')
                    ->select('id', 'titulo')
                    ->get()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener resultados públicos'
            ], 500);
        }
    }

    /**
     * Generar ranking
     */
    public function ranking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'convocatoria_id' => 'required|exists:convocatorias,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $ranking = Resultado::select([
                'resultados.*',
                'planes_negocio.titulo as plan_titulo',
                'aeos.nombre as aeo_nombre',
                'aeos.logo as aeo_logo',
                DB::raw('ROW_NUMBER() OVER (ORDER BY total_puntos DESC) as posicion')
            ])
            ->join('planes_negocio', 'resultados.plan_negocio_id', '=', 'planes_negocio.id')
            ->join('aeos', 'planes_negocio.aeo_id', '=', 'aeos.id')
            ->where('resultados.convocatoria_id', $request->convocatoria_id)
            ->where('resultados.es_final', true)
            ->orderBy('total_puntos', 'desc')
            ->get();

            $estadisticas = [
                'total_participantes' => $ranking->count(),
                'puntaje_maximo' => $ranking->max('total_puntos') ?? 0,
                'puntaje_minimo' => $ranking->min('total_puntos') ?? 0,
                'puntaje_promedio' => round($ranking->avg('total_puntos') ?? 0, 2),
                'aprobados' => $ranking->where('aprobado', true)->count(),
                'excelentes' => $ranking->where('nivel', 'excelente')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $ranking,
                'stats' => $estadisticas,
                'convocatoria' => \App\Models\Convocatoria::find($request->convocatoria_id)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar ranking',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreResultadoRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();

            // Verificar que no existe ya un resultado para esta evaluación y plan
            $existe = Resultado::where('plan_negocio_id', $data['plan_negocio_id'])
                ->where('evaluacion_id', $data['evaluacion_id'])
                ->exists();

            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un resultado para esta evaluación y plan de negocio'
                ], 422);
            }

            // Obtener información del plan de negocio
            $plan = \App\Models\PlanNegocio::with(['convocatoria', 'aeo'])
                ->findOrFail($data['plan_negocio_id']);

            // Completar datos automáticamente
            $data['convocatoria_id'] = $plan->convocatoria_id;
            $data['aeo_id'] = $plan->aeo_id;
            $data['evaluador_id'] = auth()->id();
            $data['fecha_evaluacion'] = $data['fecha_evaluacion'] ?? now();

            // Determinar nivel basado en el puntaje
            $data['nivel'] = $this->determinarNivel($data['total_puntos']);
            $data['aprobado'] = in_array($data['nivel'], ['excelente', 'aprobado']);

            // Procesar archivos
            $data = $this->processUploadedFiles($data, $request);

            // Crear resultado
            $resultado = Resultado::create($data);

            // Actualizar estado del plan de negocio si es aprobado
            if ($data['aprobado'] && $data['es_final']) {
                $plan->update(['estado' => 'aprobado']);
            }

            // Actualizar ranking si es resultado final
            if ($data['es_final']) {
                $resultado->actualizarRanking();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Resultado registrado exitosamente',
                'data' => $resultado->load(['planNegocio', 'evaluacion', 'evaluador']),
                'files' => [
                    'imagen_resultado' => $resultado->url_imagen_resultado,
                    'archivo_adjunto' => $resultado->url_archivo_adjunto
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // Eliminar archivos subidos en caso de error
            if (isset($data['imagen_resultado'])) {
                Storage::disk('public')->delete($data['imagen_resultado']);
            }
            if (isset($data['archivo_adjunto'])) {
                Storage::disk('public')->delete($data['archivo_adjunto']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el resultado',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Determinar nivel basado en puntaje
     */
    private function determinarNivel($puntaje)
    {
        if ($puntaje >= 90) {
            return 'excelente';
        } elseif ($puntaje >= 70) {
            return 'aprobado';
        } elseif ($puntaje >= 50) {
            return 'regular';
        } else {
            return 'insuficiente';
        }
    }

    /**
     * Procesar archivos subidos
     */
    private function processUploadedFiles(array $data, Request $request)
    {
        // Procesar imagen de resultado
        if ($request->hasFile('imagen_resultado')) {
            $file = $request->file('imagen_resultado');
            $path = $file->store('resultados/imagenes', 'public');

            $data['imagen_resultado'] = $path;
            $data['imagen_resultado_original_name'] = $file->getClientOriginalName();
            $data['imagen_resultado_size'] = $file->getSize();
            $data['imagen_resultado_mime_type'] = $file->getMimeType();
            $data['imagen_resultado_extension'] = $file->getClientOriginalExtension();
        }

        // Procesar archivo adjunto
        if ($request->hasFile('archivo_adjunto')) {
            $file = $request->file('archivo_adjunto');
            $path = $file->store('resultados/adjuntos', 'public');

            $data['archivo_adjunto'] = $path;
            $data['archivo_adjunto_original_name'] = $file->getClientOriginalName();
            $data['archivo_adjunto_size'] = $file->getSize();
            $data['archivo_adjunto_mime_type'] = $file->getMimeType();
            $data['archivo_adjunto_extension'] = $file->getClientOriginalExtension();
        }

        return $data;
    }

    /**
     * Display the specified resource.
     */
    public function show(Resultado $resultado)
    {
        try {
            // Cargar relaciones completas
            $resultado->load([
                'planNegocio',
                'planNegocio.convocatoria',
                'planNegocio.aeo',
                'evaluacion',
                'evaluacion.criterios',
                'evaluador',
                'convocatoria',
                'aeo',
                'comunicados'
            ]);

            // Obtener auditoría
            $auditoria = $resultado->activityLogs()
                ->with('causer:id,nombre,email')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Generar datos para gráfico
            $grafico = $resultado->generarGraficoResultados();

            return response()->json([
                'success' => true,
                'data' => $resultado,
                'grafico' => $grafico,
                'audit_logs' => $auditoria,
                'related_results' => Resultado::where('plan_negocio_id', $resultado->plan_negocio_id)
                    ->where('id', '!=', $resultado->id)
                    ->with('evaluacion')
                    ->get()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el resultado'
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateResultadoRequest $request, Resultado $resultado)
    {
        // Verificar permisos (solo evaluador original o admin)
        if (auth()->id() !== $resultado->evaluador_id && !auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para actualizar este resultado'
            ], 403);
        }

        DB::beginTransaction();

        try {
            $oldImages = [
                'imagen_resultado' => $resultado->imagen_resultado,
                'archivo_adjunto' => $resultado->archivo_adjunto
            ];

            $data = $request->validated();

            // Si se actualiza el puntaje, recalcular nivel
            if (isset($data['total_puntos'])) {
                $data['nivel'] = $this->determinarNivel($data['total_puntos']);
                $data['aprobado'] = in_array($data['nivel'], ['excelente', 'aprobado']);
            }

            // Procesar archivos nuevos
            $data = $this->processUploadedFiles($data, $request);

            // Actualizar resultado
            $resultado->update($data);

            // Eliminar archivos antiguos si se subieron nuevos
            $this->cleanupOldFiles($oldImages, $data);

            // Actualizar estado del plan de negocio si cambió la aprobación
            if ($resultado->isDirty('aprobado') && $resultado->es_final) {
                $plan = $resultado->planNegocio;
                $plan->update([
                    'estado' => $resultado->aprobado ? 'aprobado' : 'rechazado'
                ]);
            }

            // Actualizar ranking si es resultado final
            if ($resultado->es_final && $resultado->isDirty('total_puntos')) {
                $resultado->actualizarRanking();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Resultado actualizado exitosamente',
                'data' => $resultado->load(['planNegocio', 'evaluacion']),
                'files' => [
                    'imagen_resultado' => $resultado->url_imagen_resultado,
                    'archivo_adjunto' => $resultado->url_archivo_adjunto
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el resultado',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Limpiar archivos antiguos
     */
    private function cleanupOldFiles(array $oldFiles, array $newData)
    {
        foreach ($oldFiles as $field => $oldPath) {
            if (!empty($oldPath) && isset($newData[$field]) && $newData[$field] !== $oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resultado $resultado)
    {
        // Verificar permisos
        if (auth()->id() !== $resultado->evaluador_id && !auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para eliminar este resultado'
            ], 403);
        }

        try {
            // Obtener info de archivos antes de eliminar
            $filesInfo = [
                'imagen_resultado' => $resultado->imagen_resultado,
                'archivo_adjunto' => $resultado->archivo_adjunto
            ];

            // Actualizar plan de negocio si es necesario
            if ($resultado->es_final && $resultado->aprobado) {
                $resultado->planNegocio->update(['estado' => 'pendiente']);
            }

            // Eliminar resultado
            $resultado->delete();

            // Eliminar archivos físicos
            foreach ($filesInfo as $path) {
                if ($path) {
                    Storage::disk('public')->delete($path);
                }
            }

            // Recalcular ranking si era final
            if ($resultado->es_final) {
                $this->recalcularRanking($resultado->convocatoria_id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Resultado eliminado exitosamente',
                'deleted_files' => array_filter($filesInfo)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el resultado',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Recalcular ranking después de eliminar un resultado
     */
    private function recalcularRanking($convocatoriaId)
    {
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

    /**
     * Obtener estadísticas
     */
    public function estadisticas(Request $request)
    {
        try {
            $query = Resultado::query();

            // Aplicar filtros
            if ($request->has('convocatoria_id')) {
                $query->where('convocatoria_id', $request->convocatoria_id);
            }

            if ($request->has('fecha_desde')) {
                $query->whereDate('fecha_evaluacion', '>=', $request->fecha_desde);
            }

            if ($request->has('fecha_hasta')) {
                $query->whereDate('fecha_evaluacion', '<=', $request->fecha_hasta);
            }

            $resultados = $query->get();

            $estadisticas = [
                'total_resultados' => $resultados->count(),
                'promedio_puntaje' => round($resultados->avg('total_puntos') ?? 0, 2),
                'maximo_puntaje' => $resultados->max('total_puntos') ?? 0,
                'minimo_puntaje' => $resultados->min('total_puntos') ?? 0,
                'por_nivel' => $resultados->groupBy('nivel')->map->count(),
                'por_aprobacion' => [
                    'aprobados' => $resultados->where('aprobado', true)->count(),
                    'no_aprobados' => $resultados->where('aprobado', false)->count(),
                ],
                'por_convocatoria' => $resultados->groupBy('convocatoria_id')->map(function ($group) {
                    return [
                        'total' => $group->count(),
                        'promedio' => round($group->avg('total_puntos'), 2),
                        'aprobados' => $group->where('aprobado', true)->count(),
                    ];
                }),
            ];

            return response()->json([
                'success' => true,
                'data' => $estadisticas,
                'filters' => $request->only(['convocatoria_id', 'fecha_desde', 'fecha_hasta'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas'
            ], 500);
        }
    }

    /**
     * Exportar resultados
     */
    public function exportar(Request $request)
    {
        $request->validate([
            'convocatoria_id' => 'required|exists:convocatorias,id',
            'formato' => 'in:excel,csv,pdf',
            'tipo' => 'in:ranking,detallado,resumen'
        ]);

        try {
            // Obtener datos para exportar
            $resultados = Resultado::with([
                'planNegocio',
                'planNegocio.aeo',
                'evaluacion',
                'evaluador'
            ])
            ->where('convocatoria_id', $request->convocatoria_id)
            ->where('es_final', true)
            ->orderBy('total_puntos', 'desc')
            ->get();

            // Generar nombre de archivo
            $convocatoria = \App\Models\Convocatoria::find($request->convocatoria_id);
            $fileName = 'resultados_' . Str::slug($convocatoria->titulo) . '_' . now()->format('Ymd_His');

            // Aquí podrías usar Laravel Excel para generar el archivo
            // Por ahora retornamos los datos para que el frontend los maneje

            $exportData = [
                'convocatoria' => $convocatoria->titulo,
                'fecha_exportacion' => now()->format('d/m/Y H:i'),
                'total_resultados' => $resultados->count(),
                'resultados' => $resultados->map(function ($resultado) {
                    return [
                        'posicion' => $resultado->ranking_posicion,
                        'plan_negocio' => $resultado->planNegocio->titulo,
                        'aeo' => $resultado->planNegocio->aeo->nombre,
                        'puntaje_total' => $resultado->total_puntos,
                        'puntaje_maximo' => $resultado->puntaje_maximo,
                        'porcentaje' => $resultado->porcentaje_aprobacion,
                        'nivel' => $resultado->nivel,
                        'aprobado' => $resultado->aprobado ? 'Sí' : 'No',
                        'evaluador' => $resultado->evaluador->nombre,
                        'fecha_evaluacion' => $resultado->fecha_evaluacion->format('d/m/Y'),
                    ];
                })
            ];

            // Guardar registro de exportación
            auth()->user()->activityLogs()->create([
                'log_name' => 'exportaciones',
                'description' => "Exportación de resultados - Convocatoria: {$convocatoria->titulo}",
                'properties' => [
                    'convocatoria_id' => $request->convocatoria_id,
                    'formato' => $request->formato,
                    'tipo' => $request->tipo,
                    'total_registros' => $resultados->count()
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Datos listos para exportar',
                'data' => $exportData,
                'file_name' => $fileName . '.' . $request->formato,
                'formato' => $request->formato,
                'download_url' => route('api.resultados.download-export', [
                    'convocatoria_id' => $request->convocatoria_id,
                    'formato' => $request->formato
                ])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar resultados',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Marcar resultado como final
     */
    public function marcarComoFinal(Resultado $resultado)
    {
        if (!auth()->user()->hasRole('admin') && auth()->id() !== $resultado->evaluador_id) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para marcar como final'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Verificar que no haya otro resultado final para este plan
            $existeFinal = Resultado::where('plan_negocio_id', $resultado->plan_negocio_id)
                ->where('es_final', true)
                ->where('id', '!=', $resultado->id)
                ->exists();

            if ($existeFinal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un resultado final para este plan de negocio'
                ], 422);
            }

            $resultado->update(['es_final' => true]);

            // Actualizar ranking
            $resultado->actualizarRanking();

            // Actualizar estado del plan de negocio
            $plan = $resultado->planNegocio;
            $plan->update([
                'estado' => $resultado->aprobado ? 'aprobado' : 'rechazado'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Resultado marcado como final exitosamente',
                'data' => $resultado
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al marcar como final'
            ], 500);
        }
    }

    /**
     * Generar gráfico de resultados
     */
    public function generarGrafico(Resultado $resultado)
    {
        try {
            $grafico = $resultado->generarGraficoResultados();

            if (!$grafico) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay datos suficientes para generar el gráfico'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $grafico,
                'type' => 'bar', // o 'pie', 'line', etc.
                'options' => [
                    'responsive' => true,
                    'maintainAspectRatio' => false,
                    'title' => [
                        'display' => true,
                        'text' => 'Puntajes por Criterio'
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar gráfico'
            ], 500);
        }
    }

    /**
     * Obtener auditoría del resultado
     */
    public function auditoria(Resultado $resultado)
    {
        if (auth()->id() !== $resultado->evaluador_id && !auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado para ver la auditoría'
            ], 403);
        }

        $logs = $resultado->activityLogs()
            ->with('causer:id,nombre,email')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Descargar archivo adjunto
     */
    public function descargarAdjunto(Resultado $resultado)
    {
        if (!$resultado->archivo_adjunto) {
            return response()->json([
                'success' => false,
                'message' => 'No hay archivo adjunto'
            ], 404);
        }

        $path = storage_path('app/public/' . $resultado->archivo_adjunto);

        if (!file_exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'Archivo no encontrado'
            ], 404);
        }

        // Incrementar descargas en metadata
        $metadata = $resultado->metadata ?? [];
        $metadata['descargas'] = ($metadata['descargas'] ?? 0) + 1;
        $resultado->update(['metadata' => $metadata]);

        return response()->download(
            $path,
            $resultado->archivo_adjunto_original_name ?? 'archivo_resultado.pdf'
        );
    }

    /**
     * Crear comunicado asociado al resultado
     */
    public function crearComunicado(Resultado $resultado, Request $request)
    {
        $request->validate([
            'titulo' => 'nullable|string|max:255',
            'contenido' => 'nullable|string',
            'estado' => 'in:borrador,publicado,archivado',
            'fecha_publicacion' => 'nullable|date|after_or_equal:today'
        ]);

        try {
            $comunicado = $resultado->crearComunicadoAsociado($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Comunicado creado exitosamente',
                'data' => $comunicado,
                'resultado' => $resultado->only(['id', 'total_puntos', 'nivel'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear comunicado'
            ], 500);
        }
    }

    /**
     * Restaurar resultado eliminado
     */
    public function restore($id)
    {
        try {
            $resultado = Resultado::withTrashed()->findOrFail($id);

            // Verificar permisos
            if (auth()->id() !== $resultado->evaluador_id && !auth()->user()->hasRole('admin')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autorizado para restaurar este resultado'
                ], 403);
            }

            $resultado->restore();

            // Restaurar archivos si existen
            $resultado->update([
                'imagen_resultado' => $resultado->imagen_resultado,
                'archivo_adjunto' => $resultado->archivo_adjunto
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Resultado restaurado exitosamente',
                'data' => $resultado
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al restaurar el resultado'
            ], 500);
        }
    }

    /**
     * Eliminar permanentemente
     */
    public function forceDestroy($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Solo administradores pueden eliminar permanentemente'
            ], 403);
        }

        try {
            $resultado = Resultado::withTrashed()->findOrFail($id);

            // Eliminar archivos físicos
            $resultado->deleteFiles();

            // Eliminar permanentemente
            $resultado->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Resultado eliminado permanentemente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar permanentemente'
            ], 500);
        }
    }
}
