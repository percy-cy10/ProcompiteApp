<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluacionDetalle extends Model
{
    protected $table = 'evaluacion_detalles';

    protected $fillable = [
        'evaluacion_id',
        'criterio_id',
        'puntuacion',
        'observacion',
    ];

    // Relación con Evaluación
    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    // Relación con Criterio de Evaluación
    public function criterio()
    {
        return $this->belongsTo(CriterioEvaluacion::class, 'criterio_id');
    }
}
