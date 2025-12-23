<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResultadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_negocio_id' => 'required|exists:planes_negocio,id',
            'evaluacion_id' => 'required|exists:evaluaciones,id',
            'total_puntos' => 'required|numeric|min:0|max:100',
            'puntaje_maximo' => 'nullable|numeric|min:1|max:1000',
            'puntajes_criterios' => 'nullable|array',
            'observaciones' => 'nullable|string',
            'recomendaciones' => 'nullable|string',
            'fortalezas' => 'nullable|string',
            'debilidades' => 'nullable|string',
            'fecha_evaluacion' => 'nullable|date',
            'es_final' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'plan_negocio_id.required' => 'El plan de negocio es obligatorio',
            'evaluacion_id.required' => 'La evaluación es obligatoria',
            'total_puntos.required' => 'El puntaje total es obligatorio',
            'total_puntos.min' => 'El puntaje mínimo es 0',
            'total_puntos.max' => 'El puntaje máximo es 100'
        ];
    }
}
