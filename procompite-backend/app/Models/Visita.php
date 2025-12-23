<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resultado extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_negocio_id',
        'evaluacion_id',
        'total_puntos',
        'nivel',
        'observaciones',
    ];

    // Relación: un Resultado pertenece a un Plan de Negocio
    public function planNegocio()
    {
        return $this->belongsTo(PlanNegocio::class, 'plan_negocio_id');
    }

    // Relación: un Resultado pertenece a una Evaluación
    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class, 'evaluacion_id');
    }
}
