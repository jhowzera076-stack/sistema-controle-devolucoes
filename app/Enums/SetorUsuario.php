<?php

namespace App\Enums;

enum SetorUsuario: string
{
    case SAC = 'SAC';

    case OPERACIONAL = 'OPERACIONAL';

    case FISCAL = 'FISCAL';

    case ADMINISTRADOR = 'ADMINISTRADOR';

    public function descricao(): string
    {
        return match ($this) {

            self::SAC => 'SAC',

            self::OPERACIONAL => 'Operacional',

            self::FISCAL => 'Fiscal',

            self::ADMINISTRADOR => 'Administrador',

        };
    }

    public static function opcoes(): array
    {
        return array_map(

            fn (self $setor) => [

                'valor' => $setor->value,

                'descricao' => $setor->descricao(),

            ],

            self::cases()

        );
    }
}
