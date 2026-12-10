@props([
    'marketplace'
])

@if($marketplace)

<span {{ $attributes->merge([
    'class' => 'badge rounded-pill '.$marketplace->cor()
]) }}>

    @if(method_exists($marketplace,'icone'))

        <i class="{{ $marketplace->icone() }} me-1"></i>

    @endif

    {{ $marketplace->descricao() }}

</span>

@else

<span class="badge rounded-pill bg-secondary">

    Não informado

</span>

@endif
