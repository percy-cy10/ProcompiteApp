<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'nombre_original',
        'ruta',
        'tipo',
        'mime_type',
        'extension',
        'tamanio',
        'descripcion',
        'categoria',
        'orden',
        'metadata',
        'user_id',
    ];


    protected $casts = [
        'metadata' => 'array',
        'tamanio' => 'integer',
        'orden' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = ['url', 'tamanio_formateado'];

    /**
     * Relación polimórfica
     */
    public function documentable()
    {
        return $this->morphTo();
    }

    /**
     * Usuario que subió el documento
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accesor para URL completa
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->ruta);
    }

    /**
     * Accesor para tamaño formateado
     */
    public function getTamanioFormateadoAttribute()
    {
        if ($this->tamanio < 1024) {
            return $this->tamanio . ' B';
        } elseif ($this->tamanio < 1048576) {
            return round($this->tamanio / 1024, 2) . ' KB';
        } else {
            return round($this->tamanio / 1048576, 2) . ' MB';
        }
    }

    /**
     * Scope para documentos por tipo
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para documentos por categoría
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope para documentos de un modelo específico
     */
    public function scopeParaModelo($query, $model, $id = null)
    {
        $query->where('documentable_type', get_class($model));

        if ($id) {
            $query->where('documentable_id', $id);
        } else {
            $query->where('documentable_id', $model->id);
        }

        return $query;
    }

    /**
     * Verificar si es una imagen
     */
    public function esImagen()
    {
        return strpos($this->mime_type, 'image/') === 0;
    }

    /**
     * Verificar si es un PDF
     */
    public function esPdf()
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Obtener icono según tipo
     */
    public function getIconoAttribute()
    {
        if ($this->esImagen()) {
            return 'image';
        } elseif ($this->esPdf()) {
            return 'picture_as_pdf';
        } elseif (strpos($this->mime_type, 'word') !== false) {
            return 'description';
        } elseif (strpos($this->mime_type, 'excel') !== false) {
            return 'table_chart';
        } elseif (strpos($this->mime_type, 'zip') !== false) {
            return 'folder_zip';
        } else {
            return 'insert_drive_file';
        }
    }
}
