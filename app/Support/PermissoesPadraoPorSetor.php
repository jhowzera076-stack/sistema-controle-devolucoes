<?php

namespace App\Support;

use App\Enums\SetorUsuario;

class PermissoesPadraoPorSetor
{

    public static function obter(SetorUsuario|string $setor): array
    {
        if ($setor instanceof SetorUsuario) {
            $setor = $setor->value;
        }

        return match ($setor) {

            SetorUsuario::SAC->value => [

                'Dashboard.Visualizar',

                'Devolucoes.Visualizar',
                'Devolucoes.Cadastrar',
                'Devolucoes.Editar',
                'Devolucoes.Excluir',

                'Anexos.Visualizar',
                'Anexos.Upload',
                'Anexos.Download',
                'Anexos.Excluir',

                'Relatorios.Visualizar',
                'Relatorios.PDF',
                'Relatorios.Excel',

            ],

            SetorUsuario::OPERACIONAL->value => [

                'Dashboard.Visualizar',

                'Devolucoes.Visualizar',
                'Devolucoes.Cadastrar',
                'Devolucoes.Editar',
                'Devolucoes.Receber',

                'Anexos.Visualizar',
                'Anexos.Upload',
                'Anexos.Download',

                'Relatorios.Visualizar',
                'Relatorios.PDF',

            ],

            SetorUsuario::FISCAL->value => [

                'Dashboard.Visualizar',

                'Devolucoes.Visualizar',
                'Devolucoes.Editar',
                'Devolucoes.Concluir',

                'Anexos.Visualizar',
                'Anexos.Download',

                'Relatorios.Visualizar',
                'Relatorios.PDF',
                'Relatorios.Excel',

            ],

            SetorUsuario::ADMINISTRADOR->value => [

                '*',

            ],

            default => [],
        };
    }
}
