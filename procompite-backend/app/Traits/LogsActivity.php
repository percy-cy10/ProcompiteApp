<?php


namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function (Model $model) {
            $model->logActivity('created');
        });

        static::updated(function (Model $model) {
            $model->logActivity('updated');
        });

        static::deleted(function (Model $model) {
            $model->logActivity('deleted');
        });
    }

    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    protected function logActivity($action)
    {
        $properties = [
            'attributes' => $this->getAttributes(),
            'old' => $action === 'updated' ? $this->getOriginal() : null,
            'model' => class_basename($this),
        ];

        ActivityLog::create([
            'log_name' => $this->getTable(),
            'description' => $this->getActivityDescription($action),
            'subject_id' => $this->id,
            'subject_type' => get_class($this),
            'causer_id' => Auth::id(),
            'causer_type' => Auth::user() ? get_class(Auth::user()) : null,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    protected function getActivityDescription($action)
    {
        $modelName = class_basename($this);

        $descriptions = [
            'created' => "{$modelName} creado",
            'updated' => "{$modelName} actualizado",
            'deleted' => "{$modelName} eliminado",
        ];

        return $descriptions[$action] ?? "{$modelName} {$action}";
    }

    public function getActivityLogsAttribute()
    {
        return $this->activityLogs()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getLatestActivityAttribute()
    {
        return $this->activityLogs()
            ->latest()
            ->first();
    }
}
