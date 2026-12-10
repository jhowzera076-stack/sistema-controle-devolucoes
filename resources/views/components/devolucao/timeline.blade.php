@props([
    'historicos'
])

<ul class="list-group list-group-flush">

@foreach($historicos as $historico)

<li class="list-group-item">

    <strong>

        {{ $historico->Evento }}

    </strong>

    <br>

    <small class="text-muted">

        {{ $historico->DataRegistro }}

    </small>

</li>

@endforeach

</ul>
