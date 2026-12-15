<?php

namespace App\Integrations\Data;

final readonly class RemoteBoard
{
    public function __construct(
        public string $id,
        public string $title,
        public string $url,
        public string $ownerLogin,
        public bool $isPublic,
        public bool $canUpdate,
    ) {}
}
