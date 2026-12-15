<?php

namespace App\Enums;

/** Colunas do Kanban do TI Vagas. */
enum ApplicationStatus: string
{
    case Saved = 'saved';
    case Applied = 'applied';
    case Test = 'test';
    case Interview = 'interview';
    case Offer = 'offer';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Saved => 'Salva',
            self::Applied => 'Candidatura enviada',
            self::Test => 'Teste técnico',
            self::Interview => 'Entrevista',
            self::Offer => 'Proposta',
            self::Closed => 'Encerrada',
        };
    }

    /**
     * Nomes de opções externas considerados equivalentes, já normalizados.
     * Só entram termos sem ambiguidade: "Done", por exemplo, pode ser aprovação
     * ou recusa e precisa ser escolhido pelo usuário.
     *
     * @return list<string>
     */
    public function synonyms(): array
    {
        return match ($this) {
            self::Saved => ['salva', 'salvas', 'todo', 'to do', 'a fazer', 'backlog', 'interesse'],
            self::Applied => ['candidatura enviada', 'aplicada', 'applied', 'enviada'],
            self::Test => ['teste tecnico', 'teste', 'technical test', 'assessment'],
            self::Interview => ['entrevista', 'interview', 'interviewing'],
            self::Offer => ['proposta', 'oferta', 'offer'],
            self::Closed => ['encerrada', 'encerrado', 'closed', 'rejected', 'recusada'],
        };
    }
}
