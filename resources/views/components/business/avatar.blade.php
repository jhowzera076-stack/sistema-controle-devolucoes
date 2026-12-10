@props([
    'name' => '',
    'size' => 45,
])

@php

    $iniciais = collect(explode(' ', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_substr($p, 0, 1))
        ->join('');

@endphp

<div
    {{ $attributes->merge([
        'class' => 'avatar-circle',
    ]) }}
    style="
        width: {{ $size }}px;
        height: {{ $size }}px;
        min-width: {{ $size }}px;
        font-size: {{ $size * 0.35 }}px;
    "
>

    {{ mb_strtoupper($iniciais) }}

</div>
