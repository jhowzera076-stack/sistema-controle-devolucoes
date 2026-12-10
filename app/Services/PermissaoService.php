<?php

namespace App\Services;

use App\Enums\SetorUsuario;
use App\Models\Permissao;
use App\Models\Usuario;
use App\Support\PermissoesPadraoPorSetor;
use Illuminate\Support\Facades\DB;

class PermissaoService
{

    private AuditoriaService $auditoria;

    public function __construct(
        AuditoriaService $auditoria
    ) {
        $this->auditoria = $auditoria;
    }

    public function listar()
    {
        return Permissao::query()

            ->where('Ativo', true)

            ->orderBy('Nome')

            ->get();
    }

    public function salvar(
        Usuario $usuario,
        array $permissoes
    ): void {

        DB::transaction(function () use ($usuario, $permissoes) {

            $dados = [];

            foreach ($permissoes as $permissaoId) {

                $dados[$permissaoId] = [

                    'DataCadastro' => now(),

                ];

            }

            $usuario->permissoes()->sync($dados);

            $nomesPermissoes = Permissao::query()

                ->whereIn('Id', $permissoes)

                ->pluck('Nome')

                ->implode(', ');

            $this->auditoria->registrar(

                modulo: 'Usuários',

                acao: 'Alterar Permissões',

                evento: 'Atualização de Permissões',

                registro: "Usuário #{$usuario->Id}",

                observacao: "Permissões atualizadas para {$usuario->Nome}. Permissões: {$nomesPermissoes}"

            );

        });

    }

    public function aplicarPermissoesDoSetor(
        Usuario $usuario,
        SetorUsuario $setor
    ): void {

        $nomesPermissoes = PermissoesPadraoPorSetor::obter($setor);

        if (in_array('*', $nomesPermissoes)) {

            $ids = Permissao::query()

                ->pluck('Id')

                ->toArray();

        } else {

            $ids = Permissao::query()

                ->whereIn('Nome', $nomesPermissoes)

                ->pluck('Id')

                ->toArray();

        }

        $dados = [];

        foreach ($ids as $id) {

            $dados[$id] = [

                'DataCadastro' => now(),

            ];

        }

        $usuario->permissoes()->sync($dados);

    }
}
