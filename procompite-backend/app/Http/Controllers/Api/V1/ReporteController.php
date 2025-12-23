<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseController; 
use Illuminate\Http\Request;
use App\Models\PlanNegocio;
use App\Models\Evaluacion;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends BaseController
{
    // GET /api/v1/reportes/planes-por-estado
    public function planesPorEstado(Request $request)
    {
        $data = PlanNegocio::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->get();

        return response()->json($data);
    }

    // GET /api/v1/reportes/evaluaciones-por-evaluador
    public function evaluacionesPorEvaluador()
    {
        $data = Evaluacion::selectRaw('evaluador_id, COUNT(*) as total')
            ->groupBy('evaluador_id')
            ->with('evaluador:id,name')
            ->get();

        return response()->json($data);
    }

    // Export PDF (simple placeholder)
    public function planesPorEstadoPdf(Request $request)
    {
        // Aquí puedes integrar dompdf/laravel-dompdf o snappy
        $data = $this->planesPorEstado($request)->getData();
        // placeholder: devolver JSON si no hay librería PDF instalada
        return response()->json([
            'message' => 'Generación PDF no implementada. Integra dompdf y reemplaza este método.',
            'data' => $data
        ]);
    }

    // Export Excel (stream CSV as fallback)
    public function planesPorEstadoExcel(Request $request)
    {
        $data = PlanNegocio::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->get();

        $callback = function() use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['estado','total']);
            foreach ($data as $row) {
                fputcsv($handle, [$row->estado, $row->total]);
            }
            fclose($handle);
        };

        $filename = 'planes_por_estado_'.date('Ymd_His').'.csv';
        return new StreamedResponse($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
