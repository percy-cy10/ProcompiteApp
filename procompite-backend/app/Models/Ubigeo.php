<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ubigeo extends Model
{
    protected $table = 'ubigeos';

    protected $fillable = [
        'codigo',
        'cod_dep',
        'cod_prov',
        'cod_dist',
        'tipo',
        'nombre'
    ];

    // Scope para departamentos (tipo = 'departamento' y cod_prov = '00' y cod_dist = '00')
    public function scopeDepartamentos($query)
    {
        return $query->where('tipo', 'departamento')
                    ->where('cod_prov', '00')
                    ->where('cod_dist', '00')
                    ->orderBy('nombre');
    }

    // Scope para provincias de un departamento específico
    public function scopeProvincias($query, $cod_dep)
    {
        return $query->where('tipo', 'provincia')
                    ->where('cod_dep', $cod_dep)
                    ->where('cod_dist', '00')
                    ->where('cod_prov', '!=', '00')
                    ->orderBy('nombre');
    }

    // Scope para distritos de una provincia específica
    public function scopeDistritos($query, $cod_dep, $cod_prov)
    {
        return $query->where('tipo', 'distrito')
                    ->where('cod_dep', $cod_dep)
                    ->where('cod_prov', $cod_prov)
                    ->where('cod_dist', '!=', '00')
                    ->orderBy('nombre');
    }

    // Accessor para nombre completo
    public function getNombreCompletoAttribute()
    {
        return $this->nombre;
    }

    // Relación con AEOs
    public function aeos()
    {
        return $this->hasMany(AEO::class);
    }
}
