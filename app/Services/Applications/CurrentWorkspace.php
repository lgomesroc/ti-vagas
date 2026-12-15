<?php

namespace App\Services\Applications;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * O "dono" dos dados é o navegador: um cookie com segredo aleatório identifica
 * o espaço. Ele só é criado quando a pessoa faz algo que precisa guardar dados.
 */
class CurrentWorkspace
{
    private const ATTRIBUTE = 'workspace';

    public function __construct(private readonly Request $request) {}

    /** O resultado fica na própria requisição, para que todas as partes vejam o mesmo espaço. */
    public function get(): ?Workspace
    {
        if (! $this->request->attributes->has(self::ATTRIBUTE)) {
            $workspace = Workspace::findByToken($this->request->cookie(Workspace::COOKIE));

            if ($workspace !== null && ($workspace->last_seen_at === null || $workspace->last_seen_at->lt(now()->subDay()))) {
                $workspace->forceFill(['last_seen_at' => now()])->save();
            }

            $this->request->attributes->set(self::ATTRIBUTE, $workspace);
        }

        return $this->request->attributes->get(self::ATTRIBUTE);
    }

    public function getOrCreate(): Workspace
    {
        $workspace = $this->get();

        if ($workspace === null) {
            $workspace = Workspace::start();
            $this->request->attributes->set(self::ATTRIBUTE, $workspace);
            Cookie::queue(Cookie::make(
                Workspace::COOKIE,
                $workspace->plainToken,
                60 * 24 * 365 * 2,
                '/',
                null,
                $this->request->isSecure(),
                true,
                false,
                'lax',
            ));
        }

        return $workspace;
    }

    public function forget(): void
    {
        $this->request->attributes->set(self::ATTRIBUTE, null);
        Cookie::queue(Cookie::forget(Workspace::COOKIE));
    }
}
