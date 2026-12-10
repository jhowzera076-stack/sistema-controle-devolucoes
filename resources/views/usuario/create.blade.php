@extends('layouts.app')

@section('title', 'Novo Usuário')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Novo Usuário

            </h2>

            <p class="text-muted mb-0">

                Cadastro de usuários do sistema.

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
                action="{{ route('usuarios.store') }}">

                @csrf

                <div class="row g-4">

                    {{-- Nome --}}
                    <div class="col-md-6">

                        <label class="form-label">

                            Nome

                        </label>

                        <input
                            type="text"
                            name="Nome"
                            class="form-control @error('Nome') is-invalid @enderror"
                            value="{{ old('Nome') }}"
                            required>

                        @error('Nome')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">

                        <label class="form-label">

                            E-mail

                        </label>

                        <input
                            type="email"
                            name="Email"
                            class="form-control @error('Email') is-invalid @enderror"
                            value="{{ old('Email') }}"
                            required>

                        @error('Email')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- Perfil --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Perfil

                        </label>

                        <select
                            name="Perfil"
                            class="form-select @error('Perfil') is-invalid @enderror"
                            required>

                            <option value="">

                                Selecione...

                            </option>

                            <option
                                value="Administrador"
                                @selected(old('Perfil') == 'Administrador')>

                                Administrador

                            </option>

                            <option
                                value="Usuario"
                                @selected(old('Perfil') == 'Usuario')>

                                Usuário

                            </option>

                        </select>

                        @error('Perfil')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- Setor --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Setor

                        </label>

                        <select
                            name="Setor"
                            class="form-select @error('Setor') is-invalid @enderror"
                            required>

                            <option value="">

                                Selecione...

                            </option>

                            <option
                                value="SAC"
                                @selected(old('Setor') == 'SAC')>

                                SAC

                            </option>

                            <option
                                value="OPERACIONAL"
                                @selected(old('Setor') == 'OPERACIONAL')>

                                Operacional

                            </option>

                            <option
                                value="FISCAL"
                                @selected(old('Setor') == 'FISCAL')>

                                Fiscal

                            </option>

                            <option
                                value="ADMINISTRADOR"
                                @selected(old('Setor') == 'ADMINISTRADOR')>

                                Administrador

                            </option>

                        </select>

                        @error('Setor')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- Senha --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Senha

                        </label>

                        <input
                            type="password"
                            name="Senha"
                            class="form-control @error('Senha') is-invalid @enderror"
                            required>

                        @error('Senha')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    {{-- Confirmar Senha --}}
                    <div class="col-md-4">

                        <label class="form-label">

                            Confirmar Senha

                        </label>

                        <input
                            type="password"
                            name="Senha_confirmation"
                            class="form-control"
                            required>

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

                        Salvar Usuário

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
