<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ubigeo;

class UbigeoController extends Controller
{
    /* ==============================
     |  LISTAR TODOS LOS UBIGEOS
     |==============================*/

    // GET /api/v1/ubigeo/todos
    public function todos(Request $request)
    {
        $query = Ubigeo::query();

        // Filtrar por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtrar por código de departamento
        if ($request->filled('cod_dep')) {
            $query->where('cod_dep', $request->cod_dep);
        }

        // Filtrar por código de provincia
        if ($request->filled('cod_prov')) {
            $query->where('cod_prov', $request->cod_prov);
        }

        // Buscar por nombre
        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        // Ordenar
        $orden = $request->orden ?? 'nombre';
        $direccion = $request->direccion ?? 'asc';
        $query->orderBy($orden, $direccion);

        // Paginar o devolver todos
        if ($request->filled('paginar') && $request->paginar == 'false') {
            return response()->json([
                'success' => true,
                'data' => $query->get()
            ]);
        }

        $resultados = $query->paginate($request->per_page ?? 50);

        return response()->json([
            'success' => true,
            'data' => $resultados
        ]);
    }

    /* ==============================
     |  JERARQUÍA COMPLETA
     |==============================*/

    // GET /api/v1/ubigeo/departamentos
    public function departamentos()
    {
        $departamentos = Ubigeo::departamentos()->get();

        return response()->json([
            'success' => true,
            'data' => $departamentos
        ]);
    }

    // GET /api/v1/ubigeo/provincias/{cod_dep}
    public function provincias($cod_dep)
    {
        // Validar que el departamento exista
        $departamento = Ubigeo::where('cod_dep', $cod_dep)
                            ->where('tipo', 'departamento')
                            ->first();

        if (!$departamento) {
            return response()->json([
                'success' => false,
                'message' => 'Departamento no encontrado'
            ], 404);
        }

        $provincias = Ubigeo::provincias($cod_dep)->get();

        return response()->json([
            'success' => true,
            'departamento' => $departamento,
            'data' => $provincias
        ]);
    }

    // GET /api/v1/ubigeo/distritos/{cod_dep}/{cod_prov}
    public function distritos($cod_dep, $cod_prov)
    {
        // Validar que la provincia exista
        $provincia = Ubigeo::where('cod_dep', $cod_dep)
                          ->where('cod_prov', $cod_prov)
                          ->where('tipo', 'provincia')
                          ->first();

        if (!$provincia) {
            return response()->json([
                'success' => false,
                'message' => 'Provincia no encontrada'
            ], 404);
        }

        $distritos = Ubigeo::distritos($cod_dep, $cod_prov)->get();

        return response()->json([
            'success' => true,
            'provincia' => $provincia,
            'data' => $distritos
        ]);
    }

    /* ==============================
     |  BÚSQUEDA
     |==============================*/

    // GET /api/v1/ubigeo/buscar?q=...
    public function buscar(Request $request)
    {
        $q = $request->query('q', '');

        if (empty($q)) {
            return response()->json([
                'success' => true,
                'data' => [
                    'departamentos' => [],
                    'provincias' => [],
                    'distritos' => []
                ]
            ]);
        }

        $departamentos = Ubigeo::departamentos()
                              ->where('nombre', 'like', "%{$q}%")
                              ->get();

        $provincias = Ubigeo::where('tipo', 'provincia')
                           ->where('nombre', 'like', "%{$q}%")
                           ->orderBy('nombre')
                           ->get();

        $distritos = Ubigeo::where('tipo', 'distrito')
                          ->where('nombre', 'like', "%{$q}%")
                          ->orderBy('nombre')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'departamentos' => $departamentos,
                'provincias' => $provincias,
                'distritos' => $distritos,
            ]
        ]);
    }

    /* ==============================
     |  OBTENER POR ID
     |==============================*/

    // GET /api/v1/ubigeo/{id}
    public function show($id)
    {
        $ubigeo = Ubigeo::find($id);

        if (!$ubigeo) {
            return response()->json([
                'success' => false,
                'message' => 'Ubigeo no encontrado'
            ], 404);
        }

        // Si es una provincia, incluir el departamento
        if ($ubigeo->tipo === 'provincia') {
            $departamento = Ubigeo::where('cod_dep', $ubigeo->cod_dep)
                                 ->where('tipo', 'departamento')
                                 ->first();
            $ubigeo->departamento = $departamento;
        }

        // Si es un distrito, incluir provincia y departamento
        if ($ubigeo->tipo === 'distrito') {
            $provincia = Ubigeo::where('cod_dep', $ubigeo->cod_dep)
                              ->where('cod_prov', $ubigeo->cod_prov)
                              ->where('tipo', 'provincia')
                              ->first();

            $departamento = Ubigeo::where('cod_dep', $ubigeo->cod_dep)
                                 ->where('tipo', 'departamento')
                                 ->first();

            $ubigeo->provincia = $provincia;
            $ubigeo->departamento = $departamento;
        }

        return response()->json([
            'success' => true,
            'data' => $ubigeo
        ]);
    }

    /* ==============================
     |  JERARQUÍA COMPLETA ANIDADA
     |==============================*/

    // GET /api/v1/ubigeo/jerarquia
    public function jerarquia()
    {
        // Obtener todos los departamentos con sus provincias y distritos
        $departamentos = Ubigeo::departamentos()->get()->map(function ($departamento) {
            // Obtener provincias de este departamento
            $provincias = Ubigeo::provincias($departamento->cod_dep)->get()->map(function ($provincia) {
                // Obtener distritos de esta provincia
                $distritos = Ubigeo::distritos($provincia->cod_dep, $provincia->cod_prov)->get();

                return [
                    'id' => $provincia->id,
                    'codigo' => $provincia->codigo,
                    'cod_dep' => $provincia->cod_dep,
                    'cod_prov' => $provincia->cod_prov,
                    'cod_dist' => $provincia->cod_dist,
                    'nombre' => $provincia->nombre,
                    'tipo' => $provincia->tipo,
                    'distritos' => $distritos
                ];
            });

            return [
                'id' => $departamento->id,
                'codigo' => $departamento->codigo,
                'cod_dep' => $departamento->cod_dep,
                'cod_prov' => $departamento->cod_prov,
                'cod_dist' => $departamento->cod_dist,
                'nombre' => $departamento->nombre,
                'tipo' => $departamento->tipo,
                'provincias' => $provincias
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $departamentos
        ]);
    }

    /* ==============================
     |  LISTA PARA SELECT/DROPDOWN
     |==============================*/

    // GET /api/v1/ubigeo/lista-select
    public function listaSelect(Request $request)
    {
        $query = Ubigeo::query();

        // Filtrar por tipo si se especifica
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        $ubigeos = $query->orderBy('nombre')->get();

        // Formatear para select (id, text)
        $formatted = $ubigeos->map(function ($ubigeo) {
            $tipoLabel = match($ubigeo->tipo) {
                'departamento' => ' (Departamento)',
                'provincia' => ' (Provincia)',
                'distrito' => ' (Distrito)',
                default => ''
            };

            return [
                'id' => $ubigeo->id,
                'value' => $ubigeo->id,
                'label' => $ubigeo->nombre . $tipoLabel,
                'nombre' => $ubigeo->nombre,
                'codigo' => $ubigeo->codigo,
                'tipo' => $ubigeo->tipo,
                'cod_dep' => $ubigeo->cod_dep,
                'cod_prov' => $ubigeo->cod_prov,
                'cod_dist' => $ubigeo->cod_dist,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formatted
        ]);
    }
}
