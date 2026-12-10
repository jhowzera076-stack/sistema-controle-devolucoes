<?php

namespace App\Services\Relatorios;

use App\Enums\Marketplace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioGraficoMarketplaceService
{
    /**
     * Retorna os dados do gráfico por Marketplace.
     */
    public function gerar(Builder $query): array
    {
        $dados = (clone $query)
            ->select(
                'Marketplace',
                DB::raw('COUNT(*) AS Total')
            )
            ->whereNotNull('Marketplace')
            ->groupBy('Marketplace')
            ->orderByDesc('Total')
            ->get();

        return $dados
            ->map(function ($item) {

                $marketplace = Marketplace::tryFrom(
                    $item->Marketplace
                );

                return [

                    'label' => $marketplace?->descricao() ?? $item->Marketplace,

                    'valor' => (int) $item->Total,

                ];

            })
            ->values()
            ->toArray();
    }
}
