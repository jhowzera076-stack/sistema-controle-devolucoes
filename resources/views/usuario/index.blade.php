@extends('layouts.app')

@section('title', 'Usuários')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">

                Usuários

            </h2>

            <p class="text-muted mb-0">

                Gerenciamento dos usuários do sistema.

            </p>

        </div>

    </div>

    {{-- Mensagens --}}
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    {{-- Filtros --}}
    @include('usuario.partials.filtros')

    {{-- Ações --}}
    @include('usuario.partials.acoes')

    {{-- Tabela --}}
   @include('usuario.partials.card')

</div>

@endsection
