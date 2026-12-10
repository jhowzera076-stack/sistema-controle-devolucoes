@props([
    'devolucao'
])

<div class="dropdown">

    <button
        class="btn btn-light btn-sm"
        data-bs-toggle="dropdown">

        <i class="bi bi-three-dots"></i>

    </button>

    <ul class="dropdown-menu dropdown-menu-end">

        {{ $slot }}

    </ul>

</div>
