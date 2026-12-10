@props([
    'tipo' => null
])

@php

$texto = match((int) $tipo){

    0 => 'DEVOLUÇÃO',

    1 => 'TROCA',

    2 => 'REENVIO',

    default => strtoupper((string) $tipo)

};

$classe = match((int) $tipo){

    0 => 'tipo-devolucao',

    1 => 'tipo-troca',

    2 => 'tipo-reenvio',

    default => 'tipo-default'

};

@endphp

<span class="tipo-badge {{ $classe }}">

    {{ $texto }}

</span>
