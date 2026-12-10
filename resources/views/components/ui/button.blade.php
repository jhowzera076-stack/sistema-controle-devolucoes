@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => '',
    'icon' => null,
    'href' => null,
])

@php

$classes = "btn btn-{$variant}";

if($size){

    $classes .= " btn-{$size}";

}

@endphp

@if($href)

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => $classes]) }}>

    @if($icon)

        <i class="bi {{ $icon }} me-2"></i>

    @endif

    {{ $slot }}

</a>

@else

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $classes]) }}>

    @if($icon)

        <i class="bi {{ $icon }} me-2"></i>

    @endif

    {{ $slot }}

</button>

@endif
