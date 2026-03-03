<?php

namespace App\DTOs;

readonly class ClusterData
{
    public function __construct(
        public string $name,
        public string $environment,
        public ?string $description = null,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            name: $request->validated('name'),
            environment: $request->validated('environment'),
            description: $request->validated('description'),
        );
    }
}
