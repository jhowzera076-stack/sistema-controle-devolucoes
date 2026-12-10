@extends('layouts.app')

@section('title', 'Controle de Devoluções')

@section('content')

    @include('devolucao.partials.dashboard')

    @include('devolucao.partials.actions')

    @include('devolucao.partials.filtros')

    @include('devolucao.partials.tabela')

    @include('devolucao.partials.modal.anexos')

    @include('devolucao.partials.modal.visualizar')

@endsection
