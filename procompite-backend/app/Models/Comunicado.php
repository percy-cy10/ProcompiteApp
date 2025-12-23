<?php
// app/Models/Comunicado.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Comunicado extends Model
{
    use HasFactory, SoftDeletes;

    public const ESTADO_BORRADOR  = 'borrador';
    public const ESTADO_PUBLICADO = 'publicado';
    public const ESTADO_ARCHIVADO = 'archivado';

    protected $fillable = [
        'titulo',
        'contenido',
        'resumen',
        'categoria',
        'fecha_publicacion',
        'estado',
        'imagen_portada',
        'imagen_portada_original_name',
        'imagen_portada_size',
        'imagen_portada_mime_type',
        'imagen_portada_extension',
        'tags',
        'prioridad',
        'destacado',
        'vistas',
        'user_id',
        'convocatoria_id'
    ];

    protected $casts = [
        'fecha_publicacion' => 'datetime',
        'destacado' => 'boolean',
        'prioridad' => 'integer',
        'tags' => 'array',
        'vistas' => 'integer',
    ];

    protected $appends = [
        'url_imagen_portada',
        'es_publicado',
        'fecha_formateada',
        'resumen_corto',
    ];

    /* ======================
     |  RELACIONES
     |======================*/

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function documentos()
    // {
    //     return $this->morphMany(Documento::class, 'documentable')
    //                 ->orderBy('orden');
    // }

    public function documentos(): HasMany
    {
        return $this->hasMany(ComunicadoDocumento::class);
    }

    /* ======================
     |  ACCESORES
     |======================*/

    public function getUrlImagenPortadaAttribute()
    {
        return $this->imagen_portada
            ? Storage::disk('public')->url($this->imagen_portada)
            : null;
    }

    public function getEsPublicadoAttribute()
    {
        return $this->estado === self::ESTADO_PUBLICADO
            && $this->fecha_publicacion?->isPast();
    }

    public function getFechaFormateadaAttribute()
    {
        return $this->fecha_publicacion?->format('d/m/Y H:i');
    }

    public function getResumenCortoAttribute()
    {
        return Str::limit(
            $this->resumen ?? strip_tags($this->contenido),
            150
        );
    }

    /* ======================
     |  SCOPES (CLAVE)
     |======================*/

    public function scopePublicados($query)
    {
        return $query->where('estado', self::ESTADO_PUBLICADO)
                     ->where('fecha_publicacion', '<=', now());
    }

    public function scopeBuscar($query, $texto)
    {
        if (!$texto || $texto === '0') {
            return $query;
        }

        return $query->where(function ($q) use ($texto) {
            $q->where('titulo', 'like', "%$texto%")
              ->orWhere('contenido', 'like', "%$texto%")
              ->orWhere('resumen', 'like', "%$texto%");
        });
    }
}
