    @extends('layouts.app')

    @section('title', 'Alterar Senha')

    @section('content')

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">

                    Alterar Senha

                </h2>

                <p class="text-muted mb-0">

                    Defina uma nova senha para o usuário.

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
                    action="{{ route('usuarios.senha.salvar', $usuario->Id) }}">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        {{-- Nome --}}
                        <div class="col-md-12">

                            <label class="form-label">

                                Usuário

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $usuario->Nome }}"
                                readonly>

                        </div>

                        {{-- Nova Senha --}}
                        <div class="col-md-6">

                            <label class="form-label">

                                Nova Senha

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
                        <div class="col-md-6">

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

                    <hr>

                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="{{ route('usuarios.index') }}"
                            class="btn btn-outline-secondary">

                            Cancelar

                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary">

                            <i class="bi bi-key me-2"></i>

                            Alterar Senha

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    @endsection
