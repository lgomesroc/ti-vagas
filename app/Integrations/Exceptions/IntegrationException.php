<?php

namespace App\Integrations\Exceptions;

use RuntimeException;

/** A mensagem é sempre segura para exibir ao usuário: não contém token nem resposta bruta. */
class IntegrationException extends RuntimeException {}
