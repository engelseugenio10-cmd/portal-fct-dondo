<?php

namespace App\Policies;

use App\Models\Edicao;
use App\Models\StatusEdicao;
use App\Models\User;

class EdicaoPolicy
{
    private function isAdmin(User $user): bool
    {
        return strtolower((string) ($user->role ?? $user->papel ?? $user->tipo ?? '')) === 'admin'
            || (bool) ($user->is_admin ?? false);
    }

    private function temPapel(User $user, array $papeis): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        $papel = strtolower((string) ($user->role ?? $user->papel ?? $user->tipo ?? ''));

        return in_array($papel, array_map('strtolower', $papeis), true);
    }

    private function ehDono(User $user, Edicao $edicao): bool
    {
        $donoId = $edicao->user_id ?? $edicao->autor_id ?? null;

        return $donoId !== null && (int) $donoId === (int) $user->id;
    }

    private function estaPublicadoOuAprovado(Edicao $edicao): bool
    {
        $aprovado = defined(StatusEdicao::class . '::APROVADO') ? StatusEdicao::APROVADO : 'aprovado';
        $publicado = defined(StatusEdicao::class . '::PUBLICADO') ? StatusEdicao::PUBLICADO : 'publicado';

        return in_array($edicao->status, [$aprovado, $publicado], true);
    }

    public function create(User $user): bool
    {
        return $this->temPapel($user, ['autor', 'aluno', 'estudante', 'professor', 'revisor', 'editor', 'admin']);
    }

    public function update(User $user, Edicao $edicao): bool
    {
        if ($this->temPapel($user, ['admin', 'editor'])) {
            return true;
        }

        $statusPublicado = defined(StatusEdicao::class . '::PUBLICADO') ? StatusEdicao::PUBLICADO : 'publicado';

        return $this->ehDono($user, $edicao) && $edicao->status !== $statusPublicado;
    }

    public function delete(User $user, Edicao $edicao): bool
    {
        if ($this->temPapel($user, ['admin'])) {
            return true;
        }

        $statusRascunho = defined(StatusEdicao::class . '::RASCUNHO') ? StatusEdicao::RASCUNHO : 'rascunho';

        return $this->ehDono($user, $edicao) && $edicao->status === $statusRascunho;
    }

    public function review(User $user, Edicao $edicao): bool
    {
        return $this->temPapel($user, ['professor', 'revisor', 'editor', 'admin']);
    }

    public function publish(User $user, Edicao $edicao): bool
    {
        return $this->temPapel($user, ['editor', 'admin']);
    }

    public function view(?User $user, Edicao $edicao): bool
    {
        if ($this->estaPublicadoOuAprovado($edicao)) {
            return true;
        }

        if (!$user) {
            return false;
        }

        return $this->ehDono($user, $edicao) || $this->temPapel($user, ['professor', 'revisor', 'editor', 'admin']);
    }

    public function download(?User $user, Edicao $edicao): bool
    {
        return $this->view($user, $edicao);
    }
}