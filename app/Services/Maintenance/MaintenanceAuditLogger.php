<?php

namespace App\Services\Maintenance;

use App\Models\MaintenanceActionLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class MaintenanceAuditLogger
{
    public function log(string $action, User $user): ?MaintenanceActionLog
    {
        if (! Schema::hasTable('maintenance_action_logs')) {
            Log::warning('Maintenance audit log skipped: maintenance_action_logs table is missing. Run php artisan migrate.', [
                'action' => $action,
                'user_id' => $user->id,
                'user_email' => $user->email,
                'environment' => (string) app()->environment(),
            ]);

            return null;
        }

        try {
            return MaintenanceActionLog::create([
                'action' => $action,
                'user_id' => $user->id,
                'user_email' => $user->email,
                'environment' => (string) app()->environment(),
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            Log::warning('Maintenance audit log write failed.', [
                'action' => $action,
                'user_id' => $user->id,
                'user_email' => $user->email,
                'environment' => (string) app()->environment(),
            ]);

            return null;
        }
    }
}
