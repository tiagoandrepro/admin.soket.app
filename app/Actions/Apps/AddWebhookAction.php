<?php

namespace App\Actions\Apps;

use App\Models\App;

class AddWebhookAction
{
    public function execute(App $app, array $webhookData): App
    {
        $webhooks = $app->webhooks ?? [];
        $webhooks[] = $webhookData;
        
        $app->update(['webhooks' => $webhooks]);
        
        return $app;
    }
}
