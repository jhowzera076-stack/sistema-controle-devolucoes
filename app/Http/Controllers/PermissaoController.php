<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\PermissaoService;
use Illuminate\Http\Request;

class PermissaoController extends Controller
{

    private PermissaoService $service;

    public function __construct(
        PermissaoService $service
    ) {
        $this->service = $service;
    }

    public function edit(
        Usuario $usuario
    ) {
        $usuario->load('permissoes');

        $permissoes = $this->service->listar();

        return view(
            'permissao.edit',
            compact(
                'usuario',
                'permissoes'
            )
        );
    }

    public function update(
        Request $request,
        Usuario $usuario
    ) {
        $request->validate([
            'permissoes' => ['nullable', 'array'],
            'permissoes.*' => ['integer'],
        ]);

        $this->service->salvar(
            $usuario,
            $request->input('permissoes', [])
        );

        return redirect()
            ->route(
                'usuarios.permissoes.editar',
                $usuario->Id
            )
            ->with(
                'success',
                'Permissões atualizadas com sucesso.'
            );
    }

    public function restaurar(
        Usuario $usuario
    ) {
        $this->service->aplicarPermissoesDoSetor(
            $usuario,
            $usuario->Setor
        );

        return redirect()
            ->route(
                'usuarios.permissoes.editar',
                $usuario->Id
            )
            ->with(
                'success',
                'Permissões restauradas conforme o setor.'
            );
    }
}
