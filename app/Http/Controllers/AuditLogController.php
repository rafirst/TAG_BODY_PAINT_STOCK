<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    /**
     * Map model types to user-friendly labels
     */
    private function getModelLabels(): array
    {
        return [
            'App\Models\StockIn' => 'Barang Masuk',
            'App\Models\StockOut' => 'Work Order',
            'App\Models\StockReturn' => 'Pengembalian Barang',
            'App\Models\Stock' => 'Barang Masuk',
            'App\Models\User' => 'User',
        ];
    }

    /**
     * Get actual model instance by model_type and model_id
     */
    private function getModelInstance($modelType, $modelId)
    {
        if (! $modelType || ! $modelId) {
            return null;
        }

        try {
            $model = $modelType::find($modelId);

            return $model;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get stock name from model instance
     */
    private function getStockNameFromModel($model): ?string
    {
        if (! $model) {
            return null;
        }

        $modelType = $model::class;

        if ($modelType === 'App\Models\Stock') {
            return $model->nama_barang ?? null;
        } elseif ($modelType === 'App\Models\StockIn') {
            return $model->stock?->nama_barang ?? null;
        } elseif ($modelType === 'App\Models\StockOut') {
            return $model->stock?->nama_barang ?? null;
        } elseif ($modelType === 'App\Models\StockReturn') {
            return $model->stock?->nama_barang ?? null;
        }

        return null;
    }

    /**
     * Show the audit logs page (admin only).
     */
    public function index(Request $request)
    {
        if (! Auth::user()?->is_admin) {
            throw new AuthorizationException('Hanya admin yang dapat mengakses audit log.');
        }

        $query = AuditLog::with('user')->latest();

        // Filter berdasarkan user
        if ($request->has('user') && $request->user) {
            $query->whereHas('user', fn ($q) => $q->where('name', 'like', '%'.$request->user.'%')
                ->orWhere('username', 'like', '%'.$request->user.'%')
            );
        }

        // Filter berdasarkan aksi
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        // Filter berdasarkan model/menu - include both Stock and StockIn for "Barang Masuk"
        if ($request->has('model') && $request->model) {
            if ($request->model === 'App\Models\StockIn' || $request->model === 'Barang Masuk') {
                $query->whereIn('model_type', ['App\Models\Stock', 'App\Models\StockIn']);
            } else {
                $query->where('model_type', $request->model);
            }
        }

        $logs = $query->paginate(20);

        // Load model instances untuk mendapatkan nama barang yang akurat
        $logs->each(function ($log) {
            $log->modelInstance = $this->getModelInstance($log->model_type, $log->model_id);
            $log->stockName = $this->getStockNameFromModel($log->modelInstance);
        });

        // Pass model labels to view
        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'modelLabels' => $this->getModelLabels(),
        ]);
    }
}
