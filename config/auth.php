<?php

/*
|--------------------------------------------------------------------------
| Configuração de autenticação do Laravel
|--------------------------------------------------------------------------
|
| Este arquivo define qual Model representa o usuário autenticado.
| Como o sistema foi migrado do ASP.NET, utilizamos o Model Usuario
| em vez do User padrão do Laravel.
|
*/

use App\Models\Usuario;

return [

    /*
    |--------------------------------------------------------------------------
    | Configurações padrão
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | Aqui informamos ao Laravel qual Model representa
    | os usuários do sistema.
    |
    */

    'providers' => [

        'users' => [

            'driver' => 'eloquent',

            // Nosso Model é Usuario e não User.
            'model' => Usuario::class,

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Reset de senha
    |--------------------------------------------------------------------------
    */

    'passwords' => [

        'users' => [

            'provider' => 'users',

            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),

            'expire' => 60,

            'throttle' => 60,

        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Timeout da confirmação de senha
    |--------------------------------------------------------------------------
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];