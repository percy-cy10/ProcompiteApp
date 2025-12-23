<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CriterioEvaluacion extends Model
{
    protected $table = 'criterios_evaluacion';

    protected $fillable = [
        'nombre',
        'descripcion',
        'peso',
        'etapa_id',
        'estado',
    ];
}
