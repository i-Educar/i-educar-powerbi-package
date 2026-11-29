<?php

namespace iEducar\Packages\Bis\Support;

final class Identidade
{
    public const COR = '#1e4d8c';

    public const DESTAQUE = '#2f6fed';

    public const COR_CLARA = '#e8eef8';

    public const ICONE = 'fa-chart-line';

    public const NOME = 'Business Intelligence';

    public const DESCRICAO = 'Dashboards e relatórios analíticos escolares';

    /** @return array{cor:string,destaque:string,clara:string,icone:string,nome:string,descricao:string} */
    public static function tokens(): array
    {
        return [
            'cor' => self::COR,
            'destaque' => self::DESTAQUE,
            'clara' => self::COR_CLARA,
            'icone' => self::ICONE,
            'nome' => self::NOME,
            'descricao' => self::DESCRICAO,
        ];
    }
}
