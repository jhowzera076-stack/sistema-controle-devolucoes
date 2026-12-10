<?php

namespace App\Services\Relatorios;

use App\Exports\RelatorioExport;
use App\Services\Relatorios\RelatorioService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RelatorioExcelService
{
    public function __construct(
        private RelatorioService $relatorioService
    ) {
    }

    /**
     * Exporta o relatório para Excel.
     */
    public function exportar(Request $request): BinaryFileResponse
{
    $query = $this->relatorioService->queryRelatorio($request);

    $graficos = app(RelatorioGraficoService::class)
        ->montar(clone $query);

    $dashboard = app(DashboardBuilderService::class)
        ->build(
            query: clone $query,
            graficos: $graficos,
            logo: null
        );

    return Excel::download(
        new RelatorioExport(
            clone $query,
            $dashboard
        ),
        'Relatorio_Devolucoes_' . now()->format('Ymd_His') . '.xlsx'
    );
}
}
