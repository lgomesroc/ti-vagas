<?php

namespace App\Integrations\Data;

final readonly class RemoteItem
{
    public function __construct(public string $itemId, public ?string $contentId) {}
}
