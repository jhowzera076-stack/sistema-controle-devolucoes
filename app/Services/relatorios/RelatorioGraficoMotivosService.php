<?php

namespace App\Services\Relatorios;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioGraficoMotivosService
{
    /**
     * Retorna os dados do gráfico por Motivo.
     */
    public function gerar(Builder $query): array
    {
        $dados = (clone $query)
            ->select(
                'Motivo',
                DB::raw('COUNT(*) AS Total')
            )
            ->whereNotNull('Motivo')
            ->where('Motivo', '<>', '')
            ->groupBy('Motivo')
            ->orderByDesc('Total')
            ->limit(10)
            ->get();

        return $dados
            ->map(function ($item) {

                return [

                    'label' => $item->Motivo,

                    'valor' => (int) $item->Total,

                ];

            })
            ->values()
            ->toArray();
    }
}
