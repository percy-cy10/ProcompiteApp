<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanNegocio extends Model
{
    protected $table = 'planes_negocio';

    protected $fillable = [
        'nombre',
        'descripcion',
        'convocatoria_id',
        'aeo_id',
        'user_id',
        'estado',
        'monto_solicitado',
        'monto_aprobado',
        'observaciones',
        'etapa_actual_id',
    ];
}
