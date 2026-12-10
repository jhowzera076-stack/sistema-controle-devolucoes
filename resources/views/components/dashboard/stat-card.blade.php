@props([
    'title',
    'value',
    'icon',
    'color' => 'primary',
    'subtitle' => null,
    'trend' => null,
    'iconBackground' => null,
])

@php

$iconBackground ??= match ($color) {

    'success' => 'bg-success-subtle text-success',

    'danger' => 'bg-danger-subtle text-danger',

    'warning' => 'bg-warning-subtle text-warning',

    'info' => 'bg-info-subtle text-info',

    'secondary' => 'bg-secondary-subtle text-secondary',

    default => 'bg-primary-subtle text-primary',

};

@endphp

<x-ui.card class="h-100">

    <div class="d-flex justify-content-between align-items-start">

        <div class="flex-grow-1">

            <small class="text-muted d-block">

                {{ $title }}

            </small>

            <h3 class="fw-bold mb-1 text-{{ $color }}">

                {{ $value }}

            </h3>

            @if($subtitle)

                <small class="text-muted">

                    {{ $subtitle }}

                </small>

            @endif

            @if(!is_null($trend))

                <div class="mt-2 fw-semibold {{ $trend >= 0 ? 'text-danger' : 'text-success' }}">

                    {{ $trend >= 0 ? '▲' : '▼' }}

                    {{ number_format(abs($trend), 1, ',', '.') }}%

                </div>

            @else

                @if(trim($slot))

                    <div class="mt-2 fw-semibold text-{{ $color }}">

                        {{ $slot }}

                    </div>

                @endif

            @endif

        </div>

        <div
            class="rounded-circle d-flex align-items-center justify-content-center {{ $iconBackground }}"
            style="width:52px;height:52px;">

            <i class="bi {{ $icon }} fs-4"></i>

        </div>

    </div>

</x-ui.card>
