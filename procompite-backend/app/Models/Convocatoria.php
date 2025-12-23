<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'nombre',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'codigo',
        'presupuesto',
        'ubigeo_id',
        'requisitos',
        'documentos_requeridos',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'requisitos' => 'array',
        'documentos_requeridos' => 'array',
        'presupuesto' => 'decimal:2',
    ];

    /**
     * Relaciones
     */
    public function ubigeo()
    {
        return $this->belongsTo(Ubigeo::class);
    }

    public function comunicados()
    {
        return $this->hasMany(Comunicado::class);
    }

    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }

    public function planesNegocio()
    {
        return $this->hasMany(PlanNegocio::class);
    }

    public function etapas()
    {
        return $this->hasMany(Etapa::class);
    }

    /**
     * Scopes
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', 'publicada')
                     ->where('fecha_fin', '>', now());
    }

    public function scopePublicas($query)
    {
        return $query->where('estado', 'publicada');
    }

    public function scopePorUbigeo($query, $ubigeoId)
    {
        return $query->where('ubigeo_id', $ubigeoId);
    }
}

