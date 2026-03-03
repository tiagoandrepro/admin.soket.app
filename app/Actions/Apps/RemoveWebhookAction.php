<?php

namespace App\Actions\Apps;

use App\Models\App;

class RemoveWebhookAction
{
    public function execute(App $app, int $index): App
    {
        $webhooks = $app->webhooks ?? [];
        
        if (isset($webhooks[$index])) {
            unset($webhooks[$index]);
            $app->update(['webhooks' => array_values($webhooks)]);
        }
        
        return $app;
    }
}
