<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\BaseController; 
use Illuminate\Http\Request;
use App\Models\Configuracion;

class ConfiguracionController extends BaseController
{
    public function index()
    {
        $items = Configuracion::all();
        return response()->json($items);
    }

    public function show($key)
    {
        $item = Configuracion::where('key', $key)->firstOrFail();
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|unique:configuracions,key',
            'value' => 'nullable',
            'description' => 'nullable|string'
        ]);

        $item = Configuracion::create($data);
        return response()->json($item, 201);
    }

    public function update(Request $request, $key)
    {
        $item = Configuracion::where('key', $key)->firstOrFail();

        $data = $request->validate([
            'value' => 'nullable',
            'description' => 'nullable|string'
        ]);

        $item->update($data);
        return response()->json($item);
    }

    public function destroy($key)
    {
        $item = Configuracion::where('key', $key)->firstOrFail();
        $item->delete();
        return response()->json(['message' => 'Configuración eliminada']);
    }
}
