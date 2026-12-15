<?php

namespace App\Integrations\Exceptions;

class RateLimitException extends IntegrationException
{
    public function __construct(public readonly int $retryAfter)
    {
        parent::__construct(sprintf(
            'Limite de requisições do GitHub atingido. Tente novamente em %d minuto(s).',
            max(1, (int) ceil($retryAfter / 60)),
        ));
    }
}
