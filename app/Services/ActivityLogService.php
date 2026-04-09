<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    /**
     * Mencatat aktivitas admin ke tabel activity_logs.
     *
     * @param string $action Jenis aksi (create, update, delete, restore, force_delete, approve, reject, dll.)
     * @param mixed $model Model yang terkena aksi
     * @param string $description Deskripsi singkat aksi
     * @param array|null $oldValues Nilai lama sebelum perubahan
     * @param array|null $newValues Nilai baru setelah perubahan
     */
    public static function log(string $action, $model, string $description, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->id ?? null,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'created_at' => now(),
        ]);
    }
}
