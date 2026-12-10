@extends('layouts.app')

@section('title', 'Importar Notas de Transferência')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">

            Importação de Notas de Transferência

        </h2>

        <p class="text-muted mb-0">

            Atualize várias devoluções através de uma planilha Excel.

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

@if(session('errosImportacao'))

<div class="alert alert-warning">

    <strong>

        Algumas linhas não puderam ser processadas.

    </strong>

    <hr>

    <ul class="mb-0">

        @foreach(session('errosImportacao') as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif

<form
    action="{{ route('importacoes.devolucoes.importar') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                <i class="bi bi-file-earmark-excel me-2"></i>

                Arquivo Excel

            </h5>

        </div>

        <div class="card-body">

            <div class="mb-4">

                <label class="form-label">

                    Planilha

                </label>

                <input
                    type="file"
                    name="arquivo"
                    class="form-control"
                    accept=".xlsx,.xls"
                    required>

            </div>

            <div class="alert alert-info mb-0">

                <h6 class="fw-bold">

                    Instruções

                </h6>

                <ul class="mb-0">

                    <li>Utilize a planilha exportada pelo sistema.</li>

                    <li>Não altere os nomes das colunas.</li>

                    <li>Preencha apenas a coluna <strong>Nota Transferência</strong>.</li>

                    <li>Linhas com NT em branco serão ignoradas.</li>

                    <li>Somente devoluções com status <strong>Recebido</strong> serão concluídas.</li>

                    <li>As demais linhas serão apresentadas no relatório de importação.</li>

                </ul>

            </div>

        </div>

        <div class="card-footer bg-white d-flex gap-2">

            <button
                type="submit"
                class="btn btn-success">

                <i class="bi bi-upload me-2"></i>

                Importar Planilha

            </button>

            <a
                href="{{ route('exportacoes.devolucoes') }}"
                class="btn btn-outline-primary">

                <i class="bi bi-download me-2"></i>

                Baixar Modelo

            </a>

        </div>

    </div>

</form>

@endsection
