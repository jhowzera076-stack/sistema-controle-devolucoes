@props(['modulo'])

@php

$cor = match($modulo){

    'Sistema'      => 'primary',

    'Usuários'     => 'success',

    'Permissões'   => 'warning',

    'Devoluções'   => 'info',

    'Relatórios'   => 'secondary',

    'Configurações'=> 'dark',

    default        => 'secondary',

};

@endphp

<span class="badge bg-{{ $cor }}">

    {{ $modulo }}

</span>
