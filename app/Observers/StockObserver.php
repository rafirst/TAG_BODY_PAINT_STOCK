<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class StockObserver
{
    public function created(Stock $model): void
    {
        $this->log('create', $model);
    }

    public function updated(Stock $model): void
    {
        $this->log('update', $model, $model->getChanges());
    }

    public function deleted(Stock $model): void
    {
        $this->log('delete', $model);
    }

    private function log(string $action, $model, array $changes = []): void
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
