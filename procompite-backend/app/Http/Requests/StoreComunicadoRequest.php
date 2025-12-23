<?php
// app/Http/Requests/StoreComunicadoRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComunicadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string|min:10',
            'resumen' => 'nullable|string|max:500',
            'categoria' => 'required|string|max:100',
            'fecha_publicacion' => 'required|date|after_or_equal:today',
            'estado' => 'required|in:borrador,publicado,archivado',
            'imagen_portada' => 'nullable|image|max:5120|mimes:jpeg,png,jpg,gif,webp',
            'archivo_adjunto' => 'nullable|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar',
            'convocatoria_id' => 'nullable|exists:convocatorias,id',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'prioridad' => 'nullable|integer|min:0|max:10',
            'destacado' => 'nullable|boolean',
        ];

        // Si es actualización, algunas reglas cambian
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['fecha_publicacion'] = 'required|date';
            $rules['imagen_portada'] = 'sometimes|image|max:5120|mimes:jpeg,png,jpg,gif,webp';
            $rules['archivo_adjunto'] = 'sometimes|file|max:10240|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio',
            'titulo.max' => 'El título no debe exceder los 255 caracteres',
            'contenido.required' => 'El contenido es obligatorio',
            'contenido.min' => 'El contenido debe tener al menos 10 caracteres',
            'categoria.required' => 'La categoría es obligatoria',
            'fecha_publicacion.required' => 'La fecha de publicación es obligatoria',
            'fecha_publicacion.after_or_equal' => 'La fecha de publicación debe ser hoy o una fecha futura',
            'imagen_portada.image' => 'La imagen de portada debe ser una imagen válida',
            'imagen_portada.max' => 'La imagen de portada no debe superar los 5MB',
            'imagen_portada.mimes' => 'La imagen debe ser JPEG, PNG, JPG, GIF o WEBP',
            'archivo_adjunto.file' => 'El archivo adjunto debe ser un archivo válido',
            'archivo_adjunto.max' => 'El archivo adjunto no debe superar los 10MB',
            'archivo_adjunto.mimes' => 'El archivo debe ser PDF, Word, Excel, PowerPoint, texto o comprimido',
            'tags.array' => 'Los tags deben ser un array',
            'tags.*.max' => 'Cada tag no debe exceder los 50 caracteres',
            'prioridad.min' => 'La prioridad mínima es 0',
            'prioridad.max' => 'La prioridad máxima es 10',
        ];
    }

    public function attributes(): array
    {
        return [
            'titulo' => 'título',
            'contenido' => 'contenido',
            'resumen' => 'resumen',
            'categoria' => 'categoría',
            'fecha_publicacion' => 'fecha de publicación',
            'imagen_portada' => 'imagen de portada',
            'archivo_adjunto' => 'archivo adjunto',
            'convocatoria_id' => 'convocatoria',
            'tags' => 'etiquetas',
            'prioridad' => 'prioridad',
        ];
    }

    public function prepareForValidation()
    {
        if ($this->has('tags') && is_string($this->tags)) {
            $this->merge([
                'tags' => array_map('trim', explode(',', $this->tags))
            ]);
        }

        if ($this->has('destacado')) {
            $this->merge([
                'destacado' => filter_var($this->destacado, FILTER_VALIDATE_BOOLEAN)
            ]);
        }
    }
}
