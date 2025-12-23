<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConvocatoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'        => 'sometimes|string|max:255',
            'descripcion'   => 'nullable|string',
            'fecha_inicio'  => 'nullable|date',
            'fecha_fin'     => 'nullable|date',
            'estado'        => 'sometimes|in:borrador,publicado,abierto,cerrado'
        ];
    }
}
