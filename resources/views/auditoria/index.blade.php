@extends('layouts.app')

@push('styles')

<link rel="stylesheet" href="{{ asset('css/auditoria.css') }}">

@endpush

@section('title', 'Auditoria')

@section('content')

<div class="container-fluid">

    {{-- Cabeçalho --}}
    <div class="mb-4">

        <h2 class="fw-bold mb-1">

            Auditoria do Sistema

        </h2>

        <p class="text-muted mb-0">

            Histórico completo das ações executadas pelos usuários.

        </p>

    </div>

    @include('auditoria.partials.cards')

    @include('auditoria.partials.filtros')

    @include('auditoria.partials.tabela')

</div>

@endsection
