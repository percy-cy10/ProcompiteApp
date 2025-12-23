<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AEO;
use App\Http\Requests\StoreAEORequest;
use App\Http\Requests\UpdateAEORequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AEOController extends Controller
{
    /* ======================
     |  PÚBLICOS
     |======================*/

    public function publicos(Request $request)
    {
        $query = AEO::activos()
            ->with(['ubigeo:id,cod_dep,cod_prov,cod_dist,nombre'])
            ->select([
                'id', 'codigo', 'nombre', 'tipo',
                'pais', 'email', 'telefono',
                'direccion', 'ubigeo_id', 'logo'
            ]);

        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        return $query
            ->orderBy('nombre')
            ->paginate($request->per_page ?? 10);
    }

    public function showPublic($id)
    {
        return AEO::activos()
            ->with('ubigeo', 'documentos')
            ->findOrFail($id);
    }

    /* ======================
     |  CRUD PROTEGIDO
     |======================*/

    public function index(Request $request)
    {
        $query = AEO::with(['ubigeo', 'user']);

        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        if ($request->tipo) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->destacado !== null) {
            $query->where('destacado', $request->destacado);
        }

        if ($request->ubigeo_id) {
            $query->where('ubigeo_id', $request->ubigeo_id);
        }

        if ($request->buscar !== null && $request->buscar !== '0') {
            $query->buscar($request->buscar);
        }

        if ($request->buscar === '0') {
            $query = AEO::with(['ubigeo', 'user']);
        }

        return $query
            ->orderByDesc('created_at')
            ->paginate($request->per_page ?? 15);
    }

    public function store(StoreAEORequest $request)
    {
        DB::beginTransaction();

        try {
            $aeo = AEO::create($request->validated());

            DB::commit();

            return response()->json(
                $aeo->load('ubigeo', 'user'),
                201
            );

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function show($id)
    {
        return AEO::with([
            'ubigeo',
            'user',
            'documentos'
        ])->findOrFail($id);
    }

    public function update(UpdateAEORequest $request, $id)
    {
        $aeo = AEO::findOrFail($id);
        $aeo->update($request->validated());

        return response()->json(
            $aeo->fresh()->load('ubigeo', 'user')
        );
    }

    public function destroy($id)
    {
        AEO::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Eliminado'
        ]);
    }

    /* ======================
     |  EXTRAS
     |======================*/

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:activo,inactivo'
        ]);

        $aeo = AEO::findOrFail($id);
        $aeo->update(['estado' => $request->estado]);

        return response()->json([
            'message' => 'Estado actualizado'
        ]);
    }

    public function marcarDestacado($id)
    {
        AEO::findOrFail($id)->update(['destacado' => true]);

        return response()->json(['message' => 'Destacado']);
    }

    public function quitarDestacado($id)
    {
        AEO::findOrFail($id)->update(['destacado' => false]);

        return response()->json(['message' => 'Sin destacar']);
    }
}
