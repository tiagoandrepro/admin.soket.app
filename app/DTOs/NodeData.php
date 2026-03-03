<?php

namespace App\DTOs;

readonly class NodeData
{
    public function __construct(
        public int $clusterId,
        public string $baseUrl,
        public ?string $tags = null,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            clusterId: (int) $request->validated('cluster_id'),
            baseUrl: $request->validated('base_url'),
            tags: $request->validated('tags'),
        );
    }
}
