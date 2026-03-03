<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\WebhookDeliveryLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AuditRetentionJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        // Retention: 30 days for audit logs, 7 days for delivery logs
        AuditLog::where('created_at', '<', now()->subDays(30))->delete();
        WebhookDeliveryLog::where('created_at', '<', now()->subDays(7))->delete();
    }
}
