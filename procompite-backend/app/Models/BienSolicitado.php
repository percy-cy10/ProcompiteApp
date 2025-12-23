<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BienSolicitado extends Model
{
    protected $table = 'bienes_solicitados';

    protected $fillable = [
        'plan_negocio_id',
        'nombre',
        'descripcion',
        'cantidad',
        'costo_unitario',
        'subtotal',
    ];
}
