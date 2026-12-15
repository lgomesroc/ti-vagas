<?php

namespace App\Integrations\Data;

/** Conta ou organização onde um quadro pode ser criado. */
final readonly class RemoteOwner
{
    public function __construct(public string $id, public string $login, public bool $isOrganization) {}
}
