<?php

namespace iEducar\Packages\Bis\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Restringe dados do BI às escolas do usuário de nível "Escola".
 * Admin / institucional / demais níveis: sem restrição (null).
 */
final class EscopoEscola
{
    /** @var list<int>|null|false */
    private static $cache = false;

    /**
     * null = sem restrição; [] = nenhuma escola vinculada; list<int> = IDs permitidos.
     *
     * @return list<int>|null
     */
    public static function ids(): ?array
    {
        if (self::$cache !== false) {
            return self::$cache;
        }

        try {
            $user = Auth::user();
            if (! $user || ! method_exists($user, 'isSchooling') || ! $user->isSchooling()) {
                return self::$cache = null;
            }

            $ids = $user->schools()
                ->pluck('cod_escola')
                ->map(static fn ($id): int => (int) $id)
                ->filter(static fn (int $id): bool => $id > 0)
                ->unique()
                ->values()
                ->all();

            return self::$cache = $ids;
        } catch (\Throwable) {
            return self::$cache = [];
        }
    }

    public static function restringe(): bool
    {
        return self::ids() !== null;
    }

    /** Quando o usuário tem exatamente uma escola. */
    public static function unica(): ?int
    {
        $ids = self::ids();
        if ($ids === null || count($ids) !== 1) {
            return null;
        }

        return $ids[0];
    }

    /** Sufixo para chaves de cache (evita vazamento entre usuários). */
    public static function cacheSuffix(): string
    {
        $ids = self::ids();
        if ($ids === null) {
            return '.all';
        }
        if ($ids === []) {
            return '.none';
        }

        $sorted = $ids;
        sort($sorted);

        return '.e'.implode('-', $sorted);
    }

    /**
     * Aplica whereIn em coluna de escola (ex.: matricula.ref_ref_cod_escola).
     */
    public static function aplicar(Builder $q, string $coluna): Builder
    {
        $ids = self::ids();
        if ($ids === null) {
            return $q;
        }
        if ($ids === []) {
            return $q->whereRaw('0 = 1');
        }

        return $q->whereIn($coluna, $ids);
    }

    /**
     * Garante que o ID pedido está no escopo; senão null.
     */
    public static function validar(?int $escolaId): ?int
    {
        if ($escolaId === null) {
            return null;
        }

        $ids = self::ids();
        if ($ids === null) {
            return $escolaId;
        }

        return in_array($escolaId, $ids, true) ? $escolaId : null;
    }

    /**
     * Enriquece o array de filtros das telas de relatório.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public static function enriquecerFiltros(array $filters): array
    {
        $ids = self::ids();
        $filters['escolas'] = $ids;
        $filters['escopo_restrito'] = $ids !== null;

        $unica = self::unica();
        if ($unica !== null) {
            $filters['escola'] = $unica;
        } elseif (isset($filters['escola'])) {
            $filters['escola'] = self::validar(
                $filters['escola'] !== null ? (int) $filters['escola'] : null
            );
        }

        return $filters;
    }

    /** Para testes / console. */
    public static function reset(): void
    {
        self::$cache = false;
    }
}
