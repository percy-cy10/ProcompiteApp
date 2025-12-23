<?php

namespace App\Http\Controllers\Api\V1;

// use App\Http\Controllers\Controller;
// use App\Models\Comunicado;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Models\Comunicado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ComunicadoController extends Controller
{
    // /* ======================
    //  |  PÚBLICOS
    //  |======================*/

    // public function publicos(Request $request)
    // {
    //     $perPage = $request->per_page ?? 10;

    //     return Comunicado::where('estado', 'publicado')
    //         ->when($request->buscar, function ($query) use ($request) {
    //             $query->where('titulo', 'like', '%' . $request->buscar . '%');
    //         })
    //         ->orderByDesc('fecha_publicacion')
    //         ->paginate($perPage);
    // }



    // public function recientes()
    // {
    //     return Comunicado::where('estado','publicado')
    //         ->orderByDesc('fecha_publicacion')
    //         ->limit(5)
    //         ->get();
    // }

    // public function show($id)
    // {
    //     return Comunicado::with('documentos')
    //         ->where('estado','publicado')
    //         ->findOrFail($id);
    // }

    // /* ======================
    //  |  CRUD PROTEGIDO
    //  |======================*/

    // public function index(Request $request)
    // {
    //     $buscar = $request->buscar;
    //     $estado = $request->estado;
    //     $perPage = $request->per_page ?? 10;

    //     $query = Comunicado::query();

    //     if ($buscar !== null && $buscar !== '0') {
    //         $query->where('titulo','like',"%$buscar%");
    //     }

    //     if ($estado) {
    //         $query->where('estado',$estado);
    //     }

    //     if ($buscar === '0') {
    //         $query = Comunicado::query();
    //     }

    //     return $query->orderByDesc('created_at')->paginate($perPage);
    // }

    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'titulo' => 'required|string|max:200',
    //         'contenido' => 'required',
    //         'resumen' => 'nullable|string|max:500',
    //         'categoria' => 'required',
    //         'estado' => 'required',
    //         'fecha_publicacion' => 'required|date',
    //         'tags' => 'nullable|array',
    //         'prioridad' => 'nullable|integer',
    //         'destacado' => 'boolean',
    //         'imagen_portada' => 'nullable|image|max:5120',
    //         'documentos.*' => 'file|max:10240',
    //     ]);

    //     $data['user_id'] = auth()->id();

    //     $comunicado = Comunicado::create($data);

    //     /** 📸 Imagen portada */
    //     if ($request->hasFile('imagen_portada')) {
    //         $ruta = $request->file('imagen_portada')
    //             ->store('comunicados/imagenes', 'public');

    //         $comunicado->update(['imagen_portada' => $ruta]);
    //     }

    //     /** 📎 Documentos adjuntos */
    //     if ($request->hasFile('documentos')) {
    //         foreach ($request->file('documentos') as $index => $file) {

    //             $ruta = $file->store('comunicados/documentos', 'public');

    //             $comunicado->documentos()->create([
    //                 'nombre' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
    //                 'nombre_original' => $file->getClientOriginalName(),
    //                 'ruta' => $ruta,
    //                 'tipo' => 'archivo',
    //                 'mime_type' => $file->getMimeType(),
    //                 'extension' => $file->getClientOriginalExtension(),
    //                 'tamanio' => $file->getSize(),
    //                 'orden' => $index,
    //                 'user_id' => auth()->id(),
    //             ]);
    //         }
    //     }

    //     return response()->json(
    //         $comunicado->load('documentos'),
    //         201
    //     );
    // }


    // public function update(Request $request, $id)
    // {
    //     $comunicado = Comunicado::findOrFail($id);
    //     $comunicado->update($request->all());

    //     return response()->json($comunicado);
    // }

    // public function destroy($id)
    // {
    //     Comunicado::findOrFail($id)->delete();
    //     return response()->json(['message'=>'Eliminado']);
    // }


        /* ======================
     |  PÚBLICOS
     |======================*/

    public function publicos(Request $request)
    {
        $perPage = $request->per_page ?? 10;

        return Comunicado::where('estado', 'publicado')
            ->with('documentos')
            ->when($request->buscar, function ($query) use ($request) {
                $query->where('titulo', 'like', '%' . $request->buscar . '%');
            })
            ->orderByDesc('fecha_publicacion')
            ->paginate($perPage);
    }

    public function recientes()
    {
        return Comunicado::where('estado','publicado')
            ->with('documentos')
            ->orderByDesc('fecha_publicacion')
            ->limit(5)
            ->get();
    }

    public function show($id)
    {
        return Comunicado::with('documentos')
            ->where('estado','publicado')
            ->findOrFail($id);
    }

    /* ======================
     |  CRUD PROTEGIDO
     |======================*/

    public function index(Request $request)
    {
        $buscar = $request->buscar;
        $estado = $request->estado;
        $perPage = $request->per_page ?? 10;

        $query = Comunicado::with('documentos')->withTrashed();

        if ($buscar !== null && $buscar !== '0') {
            $query->where('titulo','like',"%$buscar%");
        }

        if ($estado) {
            $query->where('estado',$estado);
        }

        if ($buscar === '0') {
            $query = Comunicado::with('documentos')->withTrashed();
        }

        return $query->orderByDesc('created_at')->paginate($perPage);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validate([
                'titulo' => 'required|string|max:200',
                'contenido' => 'required',
                'resumen' => 'nullable|string|max:500',
                'categoria' => 'required',
                'estado' => 'required',
                'fecha_publicacion' => 'required|date',
                'tags' => 'nullable|string',
                'prioridad' => 'nullable|integer',
                'destacado' => 'boolean',
                'imagen_portada' => 'nullable|image|max:5120',
                'documentos.*' => 'file|max:10240',
            ]);

            $data['user_id'] = auth()->id();

            // Convertir tags de string a array si viene del form
            if (isset($data['tags']) && is_string($data['tags'])) {
                $data['tags'] = json_decode($data['tags'], true) ?? [];
            }

            $comunicado = Comunicado::create($data);

            /** 📸 Imagen portada */
            if ($request->hasFile('imagen_portada')) {
                $file = $request->file('imagen_portada');
                $ruta = $file->store('comunicados/imagenes', 'public');

                $comunicado->imagen_portada = $ruta;
                $comunicado->imagen_portada_original_name = $file->getClientOriginalName();
                $comunicado->imagen_portada_size = $file->getSize();
                $comunicado->imagen_portada_mime_type = $file->getMimeType();
                $comunicado->imagen_portada_extension = $file->getClientOriginalExtension();
                $comunicado->save();
            }

            /** 📎 Documentos adjuntos */
            if ($request->hasFile('documentos')) {
                foreach ($request->file('documentos') as $index => $file) {
                    $ruta = $file->store('comunicados/documentos', 'public');

                    $comunicado->documentos()->create([
                        'nombre' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'nombre_original' => $file->getClientOriginalName(),
                        'ruta' => $ruta,
                        'tipo' => 'archivo',
                        'mime_type' => $file->getMimeType(),
                        'extension' => $file->getClientOriginalExtension(),
                        'tamanio' => $file->getSize(),
                        'orden' => $index,
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            DB::commit();

            return response()->json(
                $comunicado->load('documentos'),
                201
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al crear el comunicado',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $comunicado = Comunicado::findOrFail($id);

            $data = $request->validate([
                'titulo' => 'required|string|max:200',
                'contenido' => 'required',
                'resumen' => 'nullable|string|max:500',
                'categoria' => 'required',
                'estado' => 'required',
                'fecha_publicacion' => 'required|date',
                'tags' => 'nullable|string',
                'prioridad' => 'nullable|integer',
                'destacado' => 'boolean',
                'imagen_portada' => 'nullable|image|max:5120',
                'documentos.*' => 'file|max:10240',
                'documentos_eliminados' => 'nullable|array',
            ]);

            // Convertir tags de string a array si viene del form
            if (isset($data['tags']) && is_string($data['tags'])) {
                $data['tags'] = json_decode($data['tags'], true) ?? [];
            }

            // Eliminar documentos marcados para eliminar
            if ($request->has('documentos_eliminados')) {
                foreach ($request->documentos_eliminados as $docId) {
                    $documento = $comunicado->documentos()->find($docId);
                    if ($documento) {
                        Storage::disk('public')->delete($documento->ruta);
                        $documento->delete();
                    }
                }
            }

            // Actualizar imagen de portada si se envía una nueva
            if ($request->hasFile('imagen_portada')) {
                // Eliminar imagen anterior si existe
                if ($comunicado->imagen_portada) {
                    Storage::disk('public')->delete($comunicado->imagen_portada);
                }

                $file = $request->file('imagen_portada');
                $ruta = $file->store('comunicados/imagenes', 'public');

                $data['imagen_portada'] = $ruta;
                $data['imagen_portada_original_name'] = $file->getClientOriginalName();
                $data['imagen_portada_size'] = $file->getSize();
                $data['imagen_portada_mime_type'] = $file->getMimeType();
                $data['imagen_portada_extension'] = $file->getClientOriginalExtension();
            }

            $comunicado->update($data);

            /** 📎 Agregar nuevos documentos adjuntos */
            if ($request->hasFile('documentos')) {
                $ordenInicial = $comunicado->documentos()->count();

                foreach ($request->file('documentos') as $index => $file) {
                    $ruta = $file->store('comunicados/documentos', 'public');

                    $comunicado->documentos()->create([
                        'nombre' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                        'nombre_original' => $file->getClientOriginalName(),
                        'ruta' => $ruta,
                        'tipo' => 'archivo',
                        'mime_type' => $file->getMimeType(),
                        'extension' => $file->getClientOriginalExtension(),
                        'tamanio' => $file->getSize(),
                        'orden' => $ordenInicial + $index,
                        'user_id' => auth()->id(),
                    ]);
                }
            }

            DB::commit();

            return response()->json(
                $comunicado->load('documentos')
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al actualizar el comunicado',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $comunicado = Comunicado::findOrFail($id);

            // Eliminar imagen de portada
            if ($comunicado->imagen_portada) {
                Storage::disk('public')->delete($comunicado->imagen_portada);
            }

            // Eliminar documentos adjuntos
            foreach ($comunicado->documentos as $documento) {
                Storage::disk('public')->delete($documento->ruta);
                $documento->delete();
            }

            $comunicado->delete();

            DB::commit();

            return response()->json(['message'=>'Eliminado correctamente']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al eliminar el comunicado',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /* ======================
     |  EXTRAS
     |======================*/

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate(['estado'=>'required']);
        $comunicado = Comunicado::findOrFail($id);
        $comunicado->estado = $request->estado;
        $comunicado->save();

        return response()->json(['message'=>'Estado actualizado']);
    }

    public function marcarDestacado($id)
    {
        Comunicado::findOrFail($id)->update(['destacado'=>true]);
        return response()->json(['message'=>'Destacado']);
    }

    public function quitarDestacado($id)
    {
        Comunicado::findOrFail($id)->update(['destacado'=>false]);
        return response()->json(['message'=>'Sin destacar']);
    }

    public function restore($id)
    {
        Comunicado::withTrashed()->findOrFail($id)->restore();
        return response()->json(['message'=>'Restaurado']);
    }

    public function forceDestroy($id)
    {
        Comunicado::withTrashed()->findOrFail($id)->forceDelete();
        return response()->json(['message'=>'Eliminado permanentemente']);
    }
}
