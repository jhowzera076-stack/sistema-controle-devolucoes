@extends('layouts.app')

@section('title', 'Permissões do Usuário')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Permissões do Usuário

            </h2>

            <p class="text-muted mb-0">

                Gerencie as permissões individuais do usuário.

            </p>

        </div>

        <a
            href="{{ route('usuarios.index') }}"
            class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left me-2"></i>

            Voltar

        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        {{ $usuario->Nome }}

                    </h5>

                    <small class="text-muted">

                        {{ $usuario->Email }}

                    </small>

                </div>

                <div class="text-end">

                    <span class="badge bg-primary">

                        {{ $usuario->Perfil }}

                    </span>

                    <br>

                    <small class="text-muted">

                        Setor:
                        <strong>

                            {{ $usuario->setor_descricao }}

                        </strong>

                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div class="alert alert-info mb-4">

                <i class="bi bi-info-circle me-2"></i>

                As permissões abaixo podem ser alteradas manualmente.
                Caso deseje voltar às permissões padrão do setor,
                utilize o botão <strong>Restaurar permissões do setor</strong>.

            </div>

            {{-- Formulário de salvar permissões --}}
            <form
                id="formPermissoes"
                method="POST"
                action="{{ route('usuarios.permissoes.salvar', $usuario->Id) }}">

                @csrf
                @method('PUT')

                <div class="row">

                    @foreach($permissoes as $permissao)

                        <div class="col-lg-4 col-md-6 mb-3">

                            <div class="border rounded p-3 h-100">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissoes[]"
                                        value="{{ $permissao->Id }}"
                                        id="permissao{{ $permissao->Id }}"
                                        {{ $usuario->permissoes->contains('Id', $permissao->Id) ? 'checked' : '' }}>

                                    <label
                                        class="form-check-label"
                                        for="permissao{{ $permissao->Id }}">

                                        <strong>

                                            {{ $permissao->Nome }}

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            {{ $permissao->Descricao }}

                                        </small>

                                    </label>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </form>

            <hr>

            <div class="d-flex justify-content-between align-items-center">

                {{-- Formulário separado para restaurar --}}
                <form
                    method="POST"
                    action="{{ route('usuarios.permissoes.restaurar', $usuario->Id) }}">

                    @csrf
                    @method('PUT')

                    <button
                        type="submit"
                        class="btn btn-outline-warning">

                        <i class="bi bi-arrow-repeat me-2"></i>

                        Restaurar permissões do setor

                    </button>

                </form>

                <button
                    type="submit"
                    form="formPermissoes"
                    class="btn btn-primary">

                    <i class="bi bi-check-circle me-2"></i>

                    Salvar Permissões

                </button>

            </div>

        </div>

    </div>

</div>

@endsection
