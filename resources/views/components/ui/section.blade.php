@props([
    'title' => null,
    'icon' => null,
])

<section class="mb-4">

    @if($title)

        <div class="d-flex align-items-center mb-3">

            @if($icon)

                <i class="bi {{ $icon }} me-2 fs-5"></i>

            @endif

            <h5 class="mb-0">

                {{ $title }}

            </h5>

        </div>

    @endif

    {{ $slot }}

</section>
