<?php

namespace App\Services\Relatorios;

use App\Models\Devolucao;
use Illuminate\Http\Request;

class RelatorioService
{
    public function __construct(
        private RelatorioFiltroService $filtroService,
        private RelatorioCardService $cardService,
        private RelatorioGraficoService $graficoService,
        private RelatorioTabelaService $tabelaService,
        private DashboardBuilderService $dashboardBuilderService
    ) {
    }

    /**
     * Retorna todos os dados necessários para a tela de relatórios.
     */
    public function dashboard(Request $request): array
    {
        $query = $this->filtroService->query($request);

        $cards = $this->cardService->montar(clone $query);

        $graficos = $this->graficoService->montar(clone $query);

        $dashboardExcel = $this->dashboardBuilderService->build(
            query: clone $query,
            graficos: $graficos,
            logo: null // Futuramente poderá ser carregado automaticamente
        );

        $marketplaces = Devolucao::query()

            ->select('Marketplace')

            ->whereNotNull('Marketplace')

            ->where('Marketplace', '<>', '')

            ->distinct()

            ->orderBy('Marketplace')

            ->pluck('Marketplace');

        return [

            'cards' => $cards,

            'devolucoes' => $this->tabelaService->montar(clone $query),

            'graficos' => $graficos,

            'marketplaces' => $marketplaces,

            'dashboardExcel' => $dashboardExcel,

            'periodo' => [

                'inicio' => $request->input('dataInicio'),

                'fim' => $request->input('dataFim'),

            ],

            'ultimaAtualizacao' => now(),

        ];
    }

    /**
     * Retorna apenas a consulta filtrada.
     */
    public function queryRelatorio(Request $request)
    {
        return $this->filtroService->query($request);
    }
}
