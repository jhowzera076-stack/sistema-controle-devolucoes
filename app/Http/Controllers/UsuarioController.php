<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\UsuarioService;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;

class UsuarioController extends Controller
{

    private UsuarioService $service;

    public function __construct(
        UsuarioService $service
    ) {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $usuarios = $this->service->filtrar($request);

        return view(
            'usuario.index',
            compact('usuarios')
        );
    }

    public function create()
    {
        return view('usuario.create');
    }

    public function store(StoreUsuarioRequest $request)
    {
        $this->service->criar(
            $request->validated()
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuário cadastrado com sucesso.'
            );
    }

    public function show(
        Usuario $usuario
    ) {
        return view(
            'usuario.show',
            compact('usuario')
        );
    }

    public function edit(
        Usuario $usuario
    ) {
        return view(
            'usuario.edit',
            compact('usuario')
        );
    }

    public function update(
        UpdateUsuarioRequest $request,
        Usuario $usuario
    ) {
        $this->service->atualizar(
            $usuario,
            $request->validated()
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuário atualizado com sucesso.'
            );
    }

    public function destroy(
        Usuario $usuario
    ) {
        $this->service->alterarStatus(
            $usuario
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Status do usuário alterado.'
            );
    }

    public function senha(
        Usuario $usuario
    ) {
        return view(
            'usuario.senha',
            compact('usuario')
        );
    }

    public function salvarSenha(
        Request $request,
        Usuario $usuario
    ) {
        $request->validate([
            'Senha' => ['required', 'confirmed', 'min:6'],
        ]);

        $this->service->alterarSenha(
            $usuario,
            $request->Senha
        );

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Senha alterada com sucesso.'
            );
    }
}
