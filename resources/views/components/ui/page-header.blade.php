<div class="page-header d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="page-title fw-bold mb-1">

            {{ $title }}

        </h2>

        @isset($subtitle)

            <p class="page-subtitle text-muted mb-0">

                {{ $subtitle }}

            </p>

        @endisset

    </div>

    @if(trim($slot))

        <div class="page-actions">

            {{ $slot }}

        </div>

    @endif

</div>
