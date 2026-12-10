@props([
    'icon'=>null
])

<h5 class="mb-0">

    @if($icon)

        <i class="bi {{ $icon }} me-2"></i>

    @endif

    {{ $slot }}

</h5>
