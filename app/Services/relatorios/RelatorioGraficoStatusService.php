<?php

namespace App\Services\Relatorios;

use App\Enums\StatusDevolucao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioGraficoStatusService
{
    /**
     * Retorna os dados do gráfico de Status.
     */
    public function gerar(Builder $query): array
    {
        $dados = (clone $query)
            ->toBase()
            ->select(
                'Status',
                DB::raw('COUNT(*) AS Total')
            )
            ->groupBy('Status')
            ->orderBy('Status')
            ->get();

        return collect($dados)
            ->map(function ($item) {

                $status = StatusDevolucao::tryFrom(
                    (int) $item->Status
                );

                return [

                    'label' => $status?->descricao() ?? (string) $item->Status,

                    'valor' => (int) $item->Total,

                ];

            })
            ->values()
            ->toArray();
    }
}
