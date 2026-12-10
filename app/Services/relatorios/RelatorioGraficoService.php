<?php

namespace App\Services\Relatorios;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioGraficoService
{
    public function __construct(
        private RelatorioGraficoStatusService $statusService,
        private RelatorioGraficoMarketplaceService $marketplaceService,
        private RelatorioGraficoMotivosService $motivosService,
        private RelatorioGraficoFluxoService $fluxoService,
        private RelatorioGraficoTempoService $tempoService
    ) {
    }

    /**
     * Monta todos os gráficos do dashboard.
     *
     * @return array<string, array<int, array{label:string,valor:int|float}>>
     */
    public function montar(Builder $query): array
    {

        $evolucao = (clone $query)
            ->select(
                DB::raw('DATE(DataRegistro) as Data'),
                DB::raw('COUNT(*) as Total')
            )
            ->groupBy(DB::raw('DATE(DataRegistro)'))
            ->orderBy(DB::raw('DATE(DataRegistro)'))
            ->get()
            ->map(function ($item) {

                return [

                    'label' => date(
                        'd/m',
                        strtotime($item->Data)
                    ),

                    'valor' => (int) $item->Total,

                ];

            })
            ->values()
            ->toArray();

        return [

            'evolucao' => $evolucao,

            'status' => $this->statusService->gerar(
                clone $query
            ),

            'marketplace' => $this->marketplaceService->gerar(
                clone $query
            ),

            'motivos' => $this->motivosService->gerar(
                clone $query
            ),

            'fluxo' => $this->fluxoService->gerar(
                clone $query
            ),

            'tempo_medio' => $this->tempoService->gerar(
                clone $query
            ),

        ];
    }
}
