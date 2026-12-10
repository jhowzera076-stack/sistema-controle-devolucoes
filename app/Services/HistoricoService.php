<?php

namespace App\Services;

use App\Enums\Historico\AcaoHistorico;
use App\Enums\Historico\ModuloHistorico;
use App\Enums\StatusDevolucao;
use App\Models\Devolucao;
use App\Models\Historico;
use Illuminate\Support\Facades\Auth;

class HistoricoService
{

    private AuditoriaService $auditoriaService;

    public function __construct(
        AuditoriaService $auditoriaService
    ) {
        $this->auditoriaService = $auditoriaService;
    }

    public function registrar(

        ModuloHistorico $modulo,

        AcaoHistorico $acao,

        string $evento,

        ?string $registro = null,

        ?Devolucao $devolucao = null,

        ?StatusDevolucao $status = null,

        ?string $observacao = null

    ): void {

        $usuario = Auth::user();

        Historico::create([

            'DevolucaoId' => $devolucao?->Id,

            'Modulo' => $modulo->value,

            'Acao' => $acao->value,

            'Evento' => $evento,

            'Registro' => $registro,

            'Status' => $status?->value,

            'Observacao' => $observacao,

            'UsuarioId' => $usuario?->Id,

            'NomeUsuario' => $usuario?->Nome,

            'DataRegistro' => now(),

            'IP' => request()->ip(),

            'Navegador' => request()->userAgent(),

        ]);

        $this->auditoriaService->registrar(

            modulo: $modulo->value,

            acao: $acao->value,

            evento: $evento,

            registro: $registro,

            observacao: $observacao

        );
    }
}
