<?php

namespace App\Integrations\Data;

final readonly class RemoteStatusField
{
    /** @param array<string, string> $options id => nome */
    public function __construct(public string $id, public array $options) {}
}
