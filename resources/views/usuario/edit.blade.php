@extends('layouts.app')

@section('title', 'Editar Usuário')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Editar Usuário

            </h2>

            <p class="text-muted mb-0">

                Atualize as informações do usuário.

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

        <div class="card-body">

            <form
                method="POST"
                action="{{ route('usuarios.update', $usuario->Id) }}">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- Nome --}}
                    <div class="col-md-6">

                        <label class="form-label">

                            Nome

                        </label>

                        <input
                            type="text"
                            name="Nome"
                            class="form-control"
                            value="{{ old('Nome', $usuario->Nome) }}"
                            required>

                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">

                        <label class="form-label">

                            E-mail

                        </label>

                        <input
                            type="email"
                            name="Email"
                            class="form-control"
                            value="{{ old('Email', $usuario->Email) }}"
                            required>

                    </div>

                    {{-- Perfil --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Perfil

                        </label>

                        <select
                            name="Perfil"
                            class="form-select">

                            <option
                                value="Administrador"
                                @selected(old('Perfil', $usuario->Perfil) == 'Administrador')>

                                Administrador

                            </option>

                            <option
                                value="Usuario"
                                @selected(old('Perfil', $usuario->Perfil) == 'Usuario')>

                                Usuário

                            </option>

                        </select>

                    </div>

                    {{-- Setor --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Setor

                        </label>

                        <select
                            name="Setor"
                            class="form-select">

                            @foreach(\App\Enums\SetorUsuario::cases() as $setor)

                                <option
                                    value="{{ $setor->value }}"
                                    @selected(old('Setor', $usuario->Setor?->value ?? $usuario->Setor) == $setor->value)>

                                    {{ $setor->descricao() }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Status --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="Ativo"
                            class="form-select">

                            <option
                                value="1"
                                @selected(old('Ativo', $usuario->Ativo))>

                                Ativo

                            </option>

                            <option
                                value="0"
                                @selected(!old('Ativo', $usuario->Ativo))>

                                Inativo

                            </option>

                        </select>

                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('usuarios.index') }}"
                        class="btn btn-outline-secondary">

                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-check-circle me-2"></i>

                        Salvar Alterações

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
