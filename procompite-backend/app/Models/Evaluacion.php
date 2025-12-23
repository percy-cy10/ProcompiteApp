<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluacion extends Model
{
    protected $table = 'evaluaciones';

    protected $fillable = [
        'plan_negocio_id',
        'user_id',
        'fecha',
        'estado',
        'puntuacion_total',
        'observaciones',
    ];
}
