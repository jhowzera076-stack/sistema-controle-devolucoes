@props([
    'status'
])

@php
    $cor = $status?->cor() ?? 'secondary';
    $descricao = $status?->descricao() ?? 'Não informado';
@endphp

<span class="badge bg-{{ $cor }}">
    {{ $descricao }}
</span>
