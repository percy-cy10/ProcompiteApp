<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComunicadoDocumento extends Model
{
    protected $table = 'comunicado_documentos';

    protected $fillable = [
        'comunicado_id',
        'nombre',
        'nombre_original',
        'ruta',
        'tipo',
        'mime_type',
        'extension',
        'tamanio',
        'orden',
        'user_id'
    ];

    public function comunicado(): BelongsTo
    {
        return $this->belongsTo(Comunicado::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
