<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'nombre',
        'apellidos',
        'nombre_completo',
        'dni',
        'email',
        'password',
        'tipo',
        'ubigeo_id',
        'telefono',
        'estado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Auto-generar nombre completo
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($user) {
            if ($user->nombre && $user->apellidos) {
                $user->nombre_completo = $user->nombre . ' ' . $user->apellidos;
            }
        });
    }

    public function ubigeo()
    {
        return $this->belongsTo(Ubigeo::class);
    }
}
