@extends('layouts.app')

@section('title', 'Nova Devolução')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">

            Nova Devolução

        </h2>

        <p class="text-muted mb-0">

            Preencha os dados abaixo para cadastrar uma nova devolução.

        </p>

    </div>

    <a
        href="{{ route('devolucoes.index') }}"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>

        Voltar

    </a>

</div>

@if ($errors->any())

<div class="alert alert-danger">

    <strong>

        Foram encontrados erros no formulário.

    </strong>

    <ul class="mb-0 mt-2">

        @foreach ($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif

<form
    method="POST"
    action="{{ route('devolucoes.store') }}"
    enctype="multipart/form-data"
    id="formCadastro">

    @csrf

    {{-- Dados principais --}}
    @include('devolucao.partials.dados-principais')

    {{-- Motivo --}}
    @include('devolucao.partials.motivo')

    {{-- Itens --}}
    @include('devolucao.partials.itens')

    {{-- Upload --}}
    @include('devolucao.partials.upload')

    {{-- Botões --}}
    <div class="mt-4 d-flex gap-2">

        <button
            type="submit"
            class="btn btn-success btn-lg">

            <i class="bi bi-check-circle me-2"></i>

            Salvar Devolução

        </button>

        <a
            href="{{ route('devolucoes.index') }}"
            class="btn btn-outline-secondary btn-lg">

            Cancelar

        </a>

    </div>

</form>

@endsection
