<?php

namespace App\Traits;

use App\Models\AuditLog;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * @method static void created(Closure $callback)
 * @method static void updated(Closure $callback)
 * @method static void deleted(Closure $callback)
 */
trait LogsActivity
{
    /**
     * Boot the trait
     */
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            self::logActivity('create', $model);
        });

        static::updated(function ($model) {
            self::logActivity('update', $model, $model->getChanges());
        });

        static::deleted(function ($model) {
            self::logActivity('delete', $model);
        });
    }

    /**
     * Log an activity
     */
    protected static function logActivity(string $action, $model, array $changes = []): void
    {
        if (! Auth::check()) {
            return;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $model::class,
            'model_id' => $model->id ?? null,
            'changes' => ! empty($changes) ? $changes : null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
