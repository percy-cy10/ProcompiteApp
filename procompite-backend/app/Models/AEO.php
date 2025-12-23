<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ FALTA ESTO

class AEO extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'aeos';

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'pais',
        'estado',
        'destacado',
        'descripcion',
        'email',
        'telefono',
        'ubigeo_id',
        'direccion',
        'referencia',

        // Representante
        'representante_nombre',
        'representante_tipo_documento',
        'representante_numero_documento',
        'representante_cargo',
        'representante_email',
        'representante_telefono',
        'representante_fecha_nacimiento',
        'representante_nacionalidad',
        'representante_estado_civil',

        'logo',
        'user_id',
    ];

    protected $casts = [
        'destacado' => 'boolean',
        'representante_fecha_nacimiento' => 'date',
    ];

    /* ================= RELACIONES ================= */

    public function ubigeo()
    {
        return $this->belongsTo(Ubigeo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function documentos()
    {
        return $this->morphMany(Documento::class, 'documentable');
    }

    /* ================= SCOPES ================= */

    public function scopeActivos($q)
    {
        return $q->where('estado', 'activo');
    }

    public function scopeBuscar($q, $term)
    {
        return $q->where(function ($s) use ($term) {
            $s->where('nombre', 'like', "%$term%")
              ->orWhere('codigo', 'like', "%$term%")
              ->orWhere('email', 'like', "%$term%");
        });
    }
}
