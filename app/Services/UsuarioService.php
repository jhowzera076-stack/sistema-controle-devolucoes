<?php

namespace App\Services;

use App\Enums\SetorUsuario;
use App\Models\Permissao;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioService
{
    private AuditoriaService $auditoria;
    private PermissaoService $permissaoService;

    public function __construct(
        AuditoriaService $auditoria,
        PermissaoService $permissaoService
    ) {
        $this->auditoria = $auditoria;
        $this->permissaoService = $permissaoService;
    }

    public function filtrar(Request $request)
    {
        $query = Usuario::query();

        if ($request->filled('nome')) {
            $query->where('Nome', 'like', '%' . $request->nome . '%');
        }

        if ($request->filled('email')) {
            $query->where('Email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('perfil')) {
            $query->where('Perfil', $request->perfil);
        }

        if ($request->filled('ativo')) {
            $query->where('Ativo', $request->ativo);
        }

        return $query->orderBy('Nome')
            ->paginate(15)
            ->withQueryString();
    }

    public function criar(array $dados): Usuario
    {
        return DB::transaction(function () use ($dados) {

            $usuario = Usuario::create([
                'Nome'          => $dados['Nome'],
                'Email'         => $dados['Email'],
                'SenhaHash'     => Hash::make($dados['Senha']),
                'Perfil'        => $dados['Perfil'],
                'Setor'         => $dados['Setor'],
                'Ativo'         => true,
                'DataCadastro'  => now(),
                'UltimoLogin'   => null,
            ]);

            $this->permissaoService->aplicarPermissoesDoSetor(
                $usuario,
                SetorUsuario::from($dados['Setor'])
            );

            $this->auditoria->registrar(
                modulo: 'Usuários',
                acao: 'Cadastrar',
                evento: 'Cadastro de Usuário',
                registro: "Usuário #{$usuario->Id}",
                observacao: "Usuário {$usuario->Nome} cadastrado."
            );

            return $usuario;
        });
    }

    public function atualizar(Usuario $usuario, array $dados): void
    {
        DB::transaction(function () use ($usuario, $dados) {

            $setorAnterior = $usuario->Setor;

            $usuario->update([
                'Nome'   => $dados['Nome'],
                'Email'  => $dados['Email'],
                'Perfil' => $dados['Perfil'],
                'Setor'  => $dados['Setor'],
            ]);

            if ($setorAnterior?->value !== $dados['Setor']) {
                $this->permissaoService->aplicarPermissoesDoSetor(
                    $usuario->fresh(),
                    SetorUsuario::from($dados['Setor'])
                );
            }

            $this->auditoria->registrar(
                modulo: 'Usuários',
                acao: 'Editar',
                evento: 'Editar Usuário',
                registro: "Usuário #{$usuario->Id}",
                observacao: "Usuário {$usuario->Nome} atualizado."
            );
        });
    }

    public function alterarSenha(Usuario $usuario, string $senha): void
    {
        $usuario->update([
            'SenhaHash' => Hash::make($senha),
        ]);

        $this->auditoria->registrar(
            modulo: 'Usuários',
            acao: 'Alterar Senha',
            evento: 'Alteração de Senha',
            registro: "Usuário #{$usuario->Id}",
            observacao: "Senha do usuário {$usuario->Nome} alterada."
        );
    }

    public function alterarStatus(Usuario $usuario): void
    {
        $novoStatus = !$usuario->Ativo;

        $usuario->update([
            'Ativo' => $novoStatus,
        ]);

        $this->auditoria->registrar(
            modulo: 'Usuários',
            acao: 'Alterar Status',
            evento: 'Status do Usuário',
            registro: "Usuário #{$usuario->Id}",
            observacao: $novoStatus
                ? "Usuário {$usuario->Nome} ativado."
                : "Usuário {$usuario->Nome} desativado."
        );
    }
}
