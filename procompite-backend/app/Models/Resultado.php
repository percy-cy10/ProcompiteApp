<?php
// app/Models/Resultado.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\LogsActivity;
use App\Traits\HasFiles;

class Resultado extends Model
{
    use HasFactory, SoftDeletes, LogsActivity, HasFiles;

    protected $fillable = [
        'plan_negocio_id',
        'evaluacion_id',
        'convocatoria_id',
        'aeo_id',
        'total_puntos',
        'puntaje_maximo',
        'nivel',
        'puntajes_criterios',
        'observaciones',
        'recomendaciones',
        'fortalezas',
        'debilidades',
        'imagen_resultado',
        'imagen_resultado_original_name',
        'imagen_resultado_size',
        'imagen_resultado_mime_type',
        'imagen_resultado_extension',
        'archivo_adjunto',
        'archivo_adjunto_original_name',
        'archivo_adjunto_size',
        'archivo_adjunto_mime_type',
        'archivo_adjunto_extension',
        'evaluador_id',
        'fecha_evaluacion',
        'es_final',
        'aprobado',
        'ranking_posicion',
        'metadata',
    ];

    protected $casts = [
        'puntajes_criterios' => 'array',
        'fecha_evaluacion' => 'datetime',
        'es_final' => 'boolean',
        'aprobado' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'metadata' => 'array',
        'total_puntos' => 'decimal:2',
        'puntaje_maximo' => 'decimal:2',
    ];

    protected $appends = [
        'url_imagen_resultado',
        'url_archivo_adjunto',
        'porcentaje_aprobacion',
        'color_nivel',
        'icono_nivel',
        'es_aprobado',
    ];

    protected static function booted()
    {
        static::creating(function ($resultado) {
            $resultado->evaluador_id = $resultado->evaluador_id ?? auth()->id();
            $resultado->fecha_evaluacion = $resultado->fecha_evaluacion ?? now();

            // Calcular si está aprobado basado en el nivel
            $resultado->aprobado = in_array($resultado->nivel, ['excelente', 'aprobado']);

            // Generar posición en ranking si es final
            if ($resultado->es_final) {
                $resultado->actualizarRanking();
            }
        });

        static::updating(function ($resultado) {
            if ($resultado->isDirty('nivel')) {
                $resultado->aprobado = in_array($resultado->nivel, ['excelente', 'aprobado']);
            }
        });

        static::deleting(function ($resultado) {
            if ($resultado->isForceDeleting()) {
                $resultado->deleteFiles();
            }
        });
    }

    /**
     * Relaciones
     */
    public function planNegocio()
    {
        return $this->belongsTo(PlanNegocio::class);
    }

    public function evaluacion()
    {
        return $this->belongsTo(Evaluacion::class);
    }

    public function convocatoria()
    {
        return $this->belongsTo(Convocatoria::class);
    }

    public function aeo()
    {
        return $this->belongsTo(AEO::class);
    }

    public function evaluador()
    {
        return $this->belongsTo(User::class, 'evaluador_id');
    }

    public function comunicados()
    {
        return $this->morphMany(Comunicado::class, 'comunicable');
    }

    /**
     * Accesores
     */
    public function getUrlImagenResultadoAttribute()
    {
        return $this->getFileUrl($this->imagen_resultado);
    }

    public function getUrlArchivoAdjuntoAttribute()
    {
        return $this->getFileUrl($this->archivo_adjunto);
    }

    public function getPorcentajeAprobacionAttribute()
    {
        if ($this->puntaje_maximo == 0) {
            return 0;
        }
        return round(($this->total_puntos / $this->puntaje_maximo) * 100, 2);
    }

    public function getColorNivelAttribute()
    {
        $colores = [
            'excelente' => 'success',
            'aprobado' => 'primary',
            'regular' => 'warning',
            'insuficiente' => 'danger',
        ];

        return $colores[$this->nivel] ?? 'secondary';
    }

    public function getIconoNivelAttribute()
    {
        $iconos = [
            'excelente' => 'star',
            'aprobado' => 'check_circle',
            'regular' => 'warning',
            'insuficiente' => 'cancel',
        ];

        return $iconos[$this->nivel] ?? 'circle';
    }

    public function getEsAprobadoAttribute()
    {
        return $this->aprobado;
    }

    public function getPuntajeFormateadoAttribute()
    {
        return number_format($this->total_puntos, 2);
    }

    public function getPuntajeMaximoFormateadoAttribute()
    {
        return number_format($this->puntaje_maximo, 2);
    }

    /**
     * Scopes
     */
    public function scopeAprobados($query)
    {
        return $query->where('aprobado', true);
    }

    public function scopeFinales($query)
    {
        return $query->where('es_final', true);
    }

    public function scopePorConvocatoria($query, $convocatoriaId)
    {
        return $query->where('convocatoria_id', $convocatoriaId);
    }

    public function scopePorAeo($query, $aeoId)
    {
        return $query->where('aeo_id', $aeoId);
    }

    public function scopePorEvaluador($query, $evaluadorId)
    {
        return $query->where('evaluador_id', $evaluadorId);
    }

    public function scopeRanking($query, $convocatoriaId = null)
    {
        $query = $query->where('es_final', true)
                      ->orderBy('total_puntos', 'desc')
                      ->orderBy('created_at', 'asc');

        if ($convocatoriaId) {
            $query->where('convocatoria_id', $convocatoriaId);
        }

        return $query;
    }

    /**
     * Métodos
     */
    public function actualizarRanking()
    {
        $resultados = self::where('convocatoria_id', $this->convocatoria_id)
                         ->where('es_final', true)
                         ->orderBy('total_puntos', 'desc')
                         ->orderBy('created_at', 'asc')
                         ->get();

        $posicion = 1;
        foreach ($resultados as $resultado) {
            $resultado->update(['ranking_posicion' => $posicion]);
            $posicion++;
        }

        return $this;
    }

    public function generarGraficoResultados()
    {
        if (!$this->puntajes_criterios) {
            return null;
        }

        $criterios = [];
        $puntajes = [];

        foreach ($this->puntajes_criterios as $criterio => $puntaje) {
            $criterios[] = $criterio;
            $puntajes[] = $puntaje;
        }

        // Aquí podrías integrar con una librería de gráficos
        // Por ahora retornamos datos para el frontend
        return [
            'criterios' => $criterios,
            'puntajes' => $puntajes,
            'total' => $this->total_puntos,
            'maximo' => $this->puntaje_maximo,
            'porcentaje' => $this->porcentaje_aprobacion,
        ];
    }

    public function deleteFiles()
    {
        $fileFields = ['imagen_resultado', 'archivo_adjunto'];
        $this->deleteModelFiles($this, $fileFields);
    }

    public function crearComunicadoAsociado($datos = [])
    {
        $defaultData = [
            'titulo' => "Resultado de evaluación: " . $this->planNegocio->titulo,
            'contenido' => $this->generarContenidoComunicado(),
            'resumen' => "Resultado de la evaluación con puntaje: {$this->total_puntos}/{$this->puntaje_maximo}",
            'categoria' => 'resultados',
            'estado' => 'publicado',
            'fecha_publicacion' => now(),
            'destacado' => $this->nivel === 'excelente',
        ];

        $comunicadoData = array_merge($defaultData, $datos);

        return $this->comunicados()->create($comunicadoData);
    }

    private function generarContenidoComunicado()
    {
        $contenido = "<h2>Resultado de Evaluación</h2>";
        $contenido .= "<p><strong>Plan de Negocio:</strong> {$this->planNegocio->titulo}</p>";
        $contenido .= "<p><strong>Puntaje Total:</strong> {$this->total_puntos}/{$this->puntaje_maximo}</p>";
        $contenido .= "<p><strong>Nivel:</strong> {$this->nivel}</p>";
        $contenido .= "<p><strong>Evaluador:</strong> {$this->evaluador->nombre}</p>";

        if ($this->observaciones) {
            $contenido .= "<h3>Observaciones</h3><p>{$this->observaciones}</p>";
        }

        if ($this->recomendaciones) {
            $contenido .= "<h3>Recomendaciones</h3><p>{$this->recomendaciones}</p>";
        }

        return $contenido;
    }
}
