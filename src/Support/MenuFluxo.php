<?php

namespace iEducar\Packages\Bis\Support;

final class MenuFluxo
{
    /**
     * @param  array<string, bool>  $permite
     * @return list<array{nome:string,itens:list<array{rotulo:string,url:string,icone:string,chave:string}>}>
     */
    public static function grupos(array $permite = []): array
    {
        $item = static function (string $chave, string $rotulo, string $url, string $icone) use ($permite): ?array {
            if (! ($permite[$chave] ?? true)) {
                return null;
            }

            return compact('chave', 'rotulo', 'url', 'icone');
        };
        $filtrar = static fn (array $itens): array => array_values(array_filter($itens));

        return array_values(array_filter([
            [
                'nome' => 'Visão geral',
                'itens' => $filtrar([
                    $item('dashboard', 'Dashboard', '/bis', 'fa-th-large'),
                    $item('relatorios', 'Relatórios', '/bis/relatorios', 'fa-file-text-o'),
                ]),
            ],
            [
                'nome' => 'Análises',
                'itens' => $filtrar([
                    $item('matriculas', 'Matrículas', '/bis/matriculas', 'fa-user-plus'),
                    $item('turmas', 'Turmas', '/bis/turmas', 'fa-users'),
                    $item('lancamentos', 'Lançamentos', '/bis/lancamentos', 'fa-pencil-square-o'),
                    $item('indicadores', 'Indicadores', '/bis/indicadores', 'fa-line-chart'),
                ]),
            ],
            [
                'nome' => 'Temas',
                'itens' => $filtrar([
                    $item('inclusao', 'Inclusão e Diversidade', '/bis/inclusao-diversidade', 'fa-heart'),
                    $item('busca-ativa', 'Busca Ativa', '/bis/busca-ativa', 'fa-search'),
                    $item('educacenso', 'Educacenso/INEP', '/bis/educacenso', 'fa-university'),
                ]),
            ],
        ], static fn (array $g): bool => $g['itens'] !== []));
    }
}
