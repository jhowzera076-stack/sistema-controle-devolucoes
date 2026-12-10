@props(['acao'])

@php

$cor = match($acao){

    'Login'                 => 'success',

    'Logout'                => 'secondary',

    'Cadastrar'             => 'primary',

    'Editar'                => 'warning',

    'Excluir'               => 'danger',

    'Receber'               => 'info',

    'Concluir'              => 'success',

    'Alterar Senha'         => 'dark',

    'Alterar Status'        => 'warning',

    'Alterar Permissões'    => 'primary',

    default                 => 'secondary',

};

@endphp

<span class="badge bg-{{ $cor }}">

    {{ $acao }}

</span>
