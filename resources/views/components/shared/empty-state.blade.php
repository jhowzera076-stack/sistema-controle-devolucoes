@props([
    'icon' => 'bi-inbox',
    'title' => 'Nenhum registro encontrado.',
    'description' => null,
])

<div class="text-center py-5">

    <i class="bi {{ $icon }} display-3 text-secondary"></i>

    <h5 class="mt-3">

        {{ $title }}

    </h5>

    @if($description)

        <p class="text-muted mb-0">

            {{ $description }}

        </p>

    @endif

</div>
