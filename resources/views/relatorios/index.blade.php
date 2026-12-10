@extends('layouts.app')

@section('title', 'Relatórios')

@push('styles')

<link
    rel="stylesheet"
    href="{{ asset('css/relatorios/relatorios.css') }}">

@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Relatórios
        </h2>

        <p class="text-muted mb-0">
            Relatórios gerenciais das devoluções.
        </p>

    </div>

</div>

@include('relatorios.partials.filtros')

@include('relatorios.partials.exportacoes')

@include('relatorios.partials.cards')

@include('relatorios.partials.graficos')

@include('relatorios.partials.tabela')

@endsection

@push('scripts')

<script>

const cards = @json($cards);

const graficos = @json($graficos);

const categoriasEvolucao = (graficos.evolucao ?? []).map(i => i.label);
const evolucaoDiaria      = (graficos.evolucao ?? []).map(i => i.valor);

const statusLabels        = (graficos.status ?? []).map(i => i.label);
const statusSeries        = (graficos.status ?? []).map(i => i.valor);

const categoriasMarketplace = (graficos.marketplace ?? []).map(i => i.label);
const seriesMarketplace     = (graficos.marketplace ?? []).map(i => i.valor);

const categoriasMotivos = (graficos.motivos ?? []).map(i => i.label);
const seriesMotivos     = (graficos.motivos ?? []).map(i => i.valor);

const categoriasFluxo = (graficos.fluxo ?? []).map(item => item.label);

const seriesFluxo = (graficos.fluxo ?? []).map(item => item.valor);

const categoriasTempo = (graficos.tempo_medio ?? []).map(i => i.label);
const seriesTempo     = (graficos.tempo_medio ?? []).map(i => i.valor);

</script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script src="{{ asset('js/relatorios/relatorios.js') }}"></script>

@endpush
