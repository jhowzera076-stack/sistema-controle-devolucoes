@extends('layouts.app')

@section('title', 'Acesso Negado')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center mt-5">

        <div class="col-lg-7 col-xl-6">

            <div class="card border-0 shadow rounded-4">

                <div class="card-body text-center py-5 px-5">

                    {{-- Ícone --}}
                    <div class="mb-4">

                        <i
                            class="bi bi-shield-lock-fill text-danger"
                            style="font-size:5rem;">
                        </i>

                    </div>

                    {{-- Badge --}}
                    <div class="mb-4">

                        <span class="badge rounded-pill bg-danger-subtle text-danger fs-6 px-4 py-2">

                            ERRO 403 • ACESSO NEGADO

                        </span>

                    </div>

                    {{-- Título --}}
                    <h1 class="fw-bold mb-3">

                        Acesso Negado

                    </h1>

                    {{-- Texto --}}
                    <p class="text-muted fs-5 mb-3">

                        Você não possui permissão para acessar esta funcionalidade.

                    </p>

                    <p class="text-muted mb-4">

                        Caso esta funcionalidade seja necessária para o seu trabalho,
                        solicite ao administrador do sistema a liberação da permissão
                        correspondente.

                    </p>

                    <hr class="my-4">

                    <small class="text-muted d-block mb-4">

                        Se você acredita que esta mensagem foi exibida por engano,
                        entre em contato com o suporte interno.

                    </small>

                    {{-- Botões --}}
                    <div class="d-flex justify-content-center gap-3">

                        <button
                            type="button"
                            class="btn btn-outline-secondary px-4"
                            onclick="history.back()">

                            <i class="bi bi-arrow-left me-2"></i>

                            Voltar

                        </button>

                        <a
                            href="{{ route('dashboard') }}"
                            class="btn btn-primary px-4">

                            <i class="bi bi-house-door me-2"></i>

                            Dashboard

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
