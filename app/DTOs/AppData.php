<?php

namespace App\DTOs;

readonly class AppData
{
    public function __construct(
        public ?string $name = null,
        public ?string $id = null,
        public ?string $key = null,
        public ?string $secret = null,
        public bool $enabled = true,
        public bool $enableClientMessages = false,
        public bool $enableUserAuthentication = false,
        public ?int $maxConnections = null,
        public ?int $maxBackendEventsPerSec = null,
        public ?int $maxClientEventsPerSec = null,
        public ?int $maxReadReqPerSec = null,
        public ?array $webhooks = null,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            name: $request->validated('name'),
            id: $request->validated('id'),
            key: $request->validated('key'),
            secret: $request->validated('secret'),
            enabled: (bool) $request->validated('enabled', true),
            enableClientMessages: (bool) $request->validated('enable_client_messages', false),
            enableUserAuthentication: (bool) $request->validated('enable_user_authentication', false),
            maxConnections: $request->filled('max_connections') ? (int) $request->validated('max_connections') : null,
            maxBackendEventsPerSec: $request->filled('max_backend_events_per_sec') ? (int) $request->validated('max_backend_events_per_sec') : null,
            maxClientEventsPerSec: $request->filled('max_client_events_per_sec') ? (int) $request->validated('max_client_events_per_sec') : null,
            maxReadReqPerSec: $request->filled('max_read_req_per_sec') ? (int) $request->validated('max_read_req_per_sec') : null,
            webhooks: $request->validated('webhooks'),
        );
    }
}
