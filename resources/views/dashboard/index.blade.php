@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')

<link
    rel="stylesheet"
    href="{{ asset('css/dashboard/dashboard.css') }}">

@endpush

@section('content')

<div class="row mb-4">

    @include('dashboard.partials.acoes-rapidas')

</div>

@endsection

@push('scripts')

<script>

    const evolucaoDiaria = @json($evolucaoDiaria);

    const comparacaoMensal = @json($comparacaoMensal);

</script>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script src="{{ asset('js/dashboard/dashboard.js') }}"></script>

@endpush
