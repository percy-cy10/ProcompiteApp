<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseController;
use App\Models\Convocatoria;
use App\Http\Requests\ConvocatoriaStoreRequest;
use App\Http\Requests\ConvocatoriaUpdateRequest;
use App\Http\Resources\ConvocatoriaResource;


class ConvocatoriaController extends BaseController
{
    public function index()
    {
        return $this->success(ConvocatoriaResource::collection(
            Convocatoria::latest()->paginate(15)
        ));
    }

    public function store(ConvocatoriaStoreRequest $request)
    {
        $conv = Convocatoria::create($request->validated());
        return $this->success(new ConvocatoriaResource($conv));
    }

    public function show(Convocatoria $convocatoria)
    {
        return $this->success(new ConvocatoriaResource($convocatoria));
    }

    public function update(ConvocatoriaUpdateRequest $request, Convocatoria $convocatoria)
    {
        $convocatoria->update($request->validated());
        return $this->success(new ConvocatoriaResource($convocatoria));
    }

    public function destroy(Convocatoria $convocatoria)
    {
        $convocatoria->delete();
        return $this->success('Convocatoria eliminada');
    }

    // MÉTODOS PÚBLICOS
    public function publicas()
    {
        return response()->json([
            'success' => true,
            'data' => ConvocatoriaResource::collection(
                Convocatoria::where('estado', 'publicado')->get()
            )
        ]);
    }


    public function disponibles()
    {
        return $this->success(
            ConvocatoriaResource::collection(
                Convocatoria::where('estado', 'abierto')->get()
            )
        );
    }
}
