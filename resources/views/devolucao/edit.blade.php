@extends('layouts.app')

@section('title', 'Editar Devolução')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">

            Editar Devolução

        </h2>

        <p class="text-muted mb-0">

            Atualize as informações da devolução.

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

        Foram encontrados erros.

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
    action="{{ route('devolucoes.update', $devolucao) }}"
    enctype="multipart/form-data"
    id="formCadastro">

    @csrf

    @method('PUT')

    @include('devolucao.partials.dados-principais')

    @include('devolucao.partials.motivo')

    @include('devolucao.partials.itens')

    @include('devolucao.partials.upload')

    <div class="mt-4 d-flex gap-2">

        <button
            type="submit"
            class="btn btn-success btn-lg">

            <i class="bi bi-check-circle me-2"></i>

            Salvar Alterações

        </button>

        <a
            href="{{ route('devolucoes.index') }}"
            class="btn btn-outline-secondary btn-lg">

            Cancelar

        </a>

    </div>

</form>

@endsection
