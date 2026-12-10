<?php

namespace Database\Seeders;

use App\Models\Permissao;
use Illuminate\Database\Seeder;

class PermissaoSeeder extends Seeder
{

    public function run(): void
    {
        $permissoes = [

            [
                'Nome' => 'Dashboard.Visualizar',
                'Descricao' => 'Permite visualizar o dashboard.',
            ],

            [
                'Nome' => 'Devolucoes.Visualizar',
                'Descricao' => 'Permite visualizar devoluções.',
            ],

            [
                'Nome' => 'Devolucoes.Cadastrar',
                'Descricao' => 'Permite cadastrar devoluções.',
            ],

            [
                'Nome' => 'Devolucoes.Editar',
                'Descricao' => 'Permite editar devoluções.',
            ],

            [
                'Nome' => 'Devolucoes.Excluir',
                'Descricao' => 'Permite excluir devoluções.',
            ],

            [
                'Nome' => 'Devolucoes.Receber',
                'Descricao' => 'Permite receber devoluções.',
            ],

            [
                'Nome' => 'Devolucoes.Concluir',
                'Descricao' => 'Permite concluir devoluções.',
            ],

            [
                'Nome' => 'Usuarios.Visualizar',
                'Descricao' => 'Permite visualizar usuários.',
            ],

            [
                'Nome' => 'Usuarios.Cadastrar',
                'Descricao' => 'Permite cadastrar usuários.',
            ],

            [
                'Nome' => 'Usuarios.Editar',
                'Descricao' => 'Permite editar usuários.',
            ],

            [
                'Nome' => 'Usuarios.Excluir',
                'Descricao' => 'Permite excluir usuários.',
            ],

            [
                'Nome' => 'Auditoria.Visualizar',
                'Descricao' => 'Permite visualizar auditoria.',
            ],

            [
                'Nome' => 'Relatorios.Visualizar',
                'Descricao' => 'Permite visualizar relatórios.',
            ],

            [
                'Nome' => 'Relatorios.Exportar',
                'Descricao' => 'Permite exportar relatórios.',
            ],

            [
                'Nome' => 'Configuracoes',
                'Descricao' => 'Permite acessar configurações do sistema.',
            ],

        ];

        foreach ($permissoes as $permissao) {

            Permissao::updateOrCreate(

                [
                    'Nome' => $permissao['Nome'],
                ],

                [
                    'Descricao' => $permissao['Descricao'],
                    'Ativo' => true,
                    'DataCadastro' => now(),
                ]

            );

        }
    }
}
