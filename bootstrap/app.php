<?php

use App\Http\Middleware\CaptureUtmParameters;
use App\Http\Middleware\EnsureWelcomeAccepted;
use App\Http\Middleware\EvaluateNetworkReputation;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\RejectLocationOverrides;
use App\Models\Workspace;
use App\Services\Network\AbuseTracker;
use App\Services\Network\NetworkAction;
use App\Services\Network\NetworkAssessment;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // TRUSTED_PROXIES: "*" (padrão, comportamento anterior) ou uma lista de
        // IPs/CIDRs separados por vírgula. Com "*", o cabeçalho X-Forwarded-For
        // pode ser escolhido por quem acessa o servidor sem passar pelo proxy.
        $trustedProxies = trim((string) env('TRUSTED_PROXIES', '*'));

        $middleware->trustProxies(
            at: $trustedProxies === '*' || $trustedProxies === ''
                ? '*'
                : array_values(array_filter(array_map('trim', explode(',', $trustedProxies)))),
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Política de acesso por tipo de rede (VPN, proxy, Tor, datacenter).
        // Antes da sessão: acessos bloqueados não criam sessões.
        $middleware->web(prepend: [
            // Primeiro de todos: http nunca chega a criar sessão.
            ForceHttps::class,
            EvaluateNetworkReputation::class,
        ], append: [
            // Captura a primeira origem de campanha na sessão, sem alterar URLs internas.
            CaptureUtmParameters::class,
        ]);

        // O cookie do espaço já é um segredo aleatório; só o hash fica no banco.
        $middleware->encryptCookies(except: [Workspace::COOKIE]);

        $middleware->alias([
            'welcome.accepted' => EnsureWelcomeAccepted::class,
            'location.overrides' => RejectLocationOverrides::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Cada resposta 429 de um IP em "evaluate" conta como indício de
        // comportamento de robô. Redes comuns nunca são rastreadas.
        $exceptions->render(function (ThrottleRequestsException $exception, Request $request) {
            $assessment = $request->attributes->get(EvaluateNetworkReputation::ATTRIBUTE);
            $ip = $request->ip();

            if (
                $ip !== null
                && $assessment instanceof NetworkAssessment
                && $assessment->action === NetworkAction::Evaluate
            ) {
                try {
                    app(AbuseTracker::class)->recordStrike($ip);
                } catch (Throwable) {
                    // Falha no cache não pode mudar a resposta ao visitante.
                }
            }

            return null;
        });

        // MethodNotAllowedHttpException precisa ser tratado antes do callback
        // genérico: em rotas web, sempre entrega a página 405 com status explícito.
        // Rotas da API continuam sob a negociação JSON normal do Laravel.
        $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            return response()->view(
                'errors.405',
                ['exception' => $exception],
                405,
                $exception->getHeaders(),
            );
        });

        // Renderiza as páginas amigáveis explicitamente. Isso evita depender
        // da resolução interna de views namespaced do Handler do Laravel.
        $exceptions->render(function (Throwable $exception, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return null;
            }

            // O roteador pode propagar a falha de método permitido sem que ela
            // seja reconhecida pelo tipo HTTP esperado pelo renderizador.
            // A mensagem é produzida pelo próprio AbstractRouteCollection.
            $methodNotAllowed = $exception instanceof MethodNotAllowedHttpException
                || preg_match('/\bmethod is not supported for route\b/i', $exception->getMessage()) === 1;

            if (! $exception instanceof HttpExceptionInterface && ! $methodNotAllowed) {
                return null;
            }

            $status = $methodNotAllowed ? 405 : $exception->getStatusCode();

            if ($status < 400 || $status > 599) {
                return null;
            }

            $view = 'errors.'.$status;

            if (! view()->exists($view)) {
                $view = 'errors.'.intdiv($status, 100).'xx';
            }

            if (! view()->exists($view)) {
                return null;
            }

            return response()->view(
                $view,
                ['exception' => $exception],
                $status,
                $exception instanceof HttpExceptionInterface
                    ? $exception->getHeaders()
                    : [],
            );
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
