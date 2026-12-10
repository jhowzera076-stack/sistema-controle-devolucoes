<?php

namespace App\Services\Relatorios;

use App\Enums\Marketplace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioGraficoTempoService
{
    /**
     * Retorna o tempo médio de conclusão por Marketplace.
     */
    public function gerar(Builder $query): array
    {
        $dados = (clone $query)

            ->select(
                'Marketplace',
                DB::raw('AVG(DATEDIFF(DataConcluido, DataRegistro)) AS Tempo')
            )

            ->whereNotNull('Marketplace')

            ->whereNotNull('DataConcluido')

            ->groupBy('Marketplace')

            ->orderBy('Marketplace')

            ->get();

        return $dados
            ->map(function ($item) {

                $marketplace = Marketplace::tryFrom(
                    $item->Marketplace
                );

                return [

                    'label' => $marketplace?->descricao() ?? $item->Marketplace,

                    'valor' => round((float) $item->Tempo, 1),

                ];

            })
            ->values()
            ->toArray();
    }
}
