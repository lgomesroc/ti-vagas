<?php

namespace App\Services\Push;

enum PushResult
{
    case Sent;
    // O serviço informou que a inscrição não existe mais (404/410).
    case Gone;
    // A própria inscrição é inutilizável ou foi recusada.
    case Rejected;
    // Problema temporário ou do servidor: não conta contra a inscrição.
    case Retry;
}
