@props([
    'status'
])

@if($status)

<x-business.status-badge
    :status="$devolucao->Status"/>

@else

<span class="badge rounded-pill bg-secondary">

    Não informado

</span>

@endif
