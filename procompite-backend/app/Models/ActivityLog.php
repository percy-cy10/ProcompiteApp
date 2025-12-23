<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'log_name',
        'description',
        'subject_id',
        'subject_type',
        'causer_id',
        'causer_type',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function causer()
    {
        return $this->morphTo();
    }

    public function scopeForModel($query, $model)
    {
        return $query->where('subject_type', get_class($model))
                    ->where('subject_id', $model->id);
    }

    public function scopeForCauser($query, $user)
    {
        return $query->where('causer_type', get_class($user))
                    ->where('causer_id', $user->id);
    }

    public function scopeLogName($query, $logName)
    {
        return $query->where('log_name', $logName);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
