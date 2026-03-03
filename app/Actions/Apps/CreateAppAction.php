<?php

namespace App\Actions\Apps;

use App\DTOs\AppData;
use App\Models\App;

class CreateAppAction
{
    public function execute(AppData $data): App
    {
        return App::create([
            'id' => $data->id,
            'name' => $data->name,
            'key' => $data->key,
            'secret' => $data->secret,
            'enabled' => $data->enabled,
            'enable_client_messages' => $data->enableClientMessages,
            'enable_user_authentication' => $data->enableUserAuthentication,
            'max_connections' => $data->maxConnections,
            'max_backend_events_per_sec' => $data->maxBackendEventsPerSec,
            'max_client_events_per_sec' => $data->maxClientEventsPerSec,
            'max_read_req_per_sec' => $data->maxReadReqPerSec,
            'webhooks' => $data->webhooks,
        ]);
    }
}
