<?php

namespace App\Services;

use App\Models\Auditoria;

class AuditoriaService
{

    public function registrar(

        string $modulo,

        string $acao,

        string $evento,

        ?string $registro = null,

        ?string $observacao = null

    ): void {

        $usuario = auth()->user();

        Auditoria::create([

            'Modulo' => $modulo,

            'Acao' => $acao,

            'Evento' => $evento,

            'Registro' => $registro,

            'Observacao' => $observacao,

            'UsuarioId' => $usuario?->Id,

            'NomeUsuario' => $usuario?->Nome,

            'DataRegistro' => now(),

            'IP' => request()->ip(),

            'Navegador' => request()->userAgent(),

        ]);

    }

    public function filtrar($request): array
    {
        $query = Auditoria::query()

            ->when(

                $request->filled('usuario'),

                fn ($q) => $q->where(
                    'NomeUsuario',
                    'like',
                    '%' . $request->usuario . '%'
                )

            )

            ->when(

                $request->filled('evento'),

                fn ($q) => $q->where(
                    'Evento',
                    'like',
                    '%' . $request->evento . '%'
                )

            )

            ->when(

                $request->filled('modulo'),

                fn ($q) => $q->where(
                    'Modulo',
                    $request->modulo
                )

            )

            ->when(

                $request->filled('acao'),

                fn ($q) => $q->where(
                    'Acao',
                    $request->acao
                )

            )

            ->when(

                $request->filled('data'),

                fn ($q) => $q->whereDate(
                    'DataRegistro',
                    $request->data
                )

            );

        return [

            'auditorias' => (clone $query)

                ->orderByDesc('DataRegistro')

                ->paginate(20)

                ->withQueryString(),

            'cards' => [

                'total' => Auditoria::count(),

                'hoje' => Auditoria::whereDate(
                    'DataRegistro',
                    today()
                )->count(),

                'usuarios' => Auditoria::distinct('UsuarioId')
                    ->count('UsuarioId'),

                'ultimo' => Auditoria::latest('DataRegistro')
                    ->first(),

            ],

        ];
    }
}
