<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermissao
{

    public function handle(
        Request $request,
        Closure $next,
        string $permissao
    ): Response {

        $usuario = auth()->user();

        if (!$usuario) {

            abort(401);

        }

        if (!$usuario->possuiPermissao($permissao)) {

            abort(
                403,
                'Você não possui permissão para acessar esta funcionalidade.'
            );

        }

        return $next($request);
    }
}
