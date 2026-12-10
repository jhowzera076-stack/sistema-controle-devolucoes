<?php

namespace App\Services\Relatorios;

use App\Services\Relatorios\RelatorioService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RelatorioPdfService
{
    public function __construct(
        private RelatorioService $relatorioService
    ) {
    }

    /**
     * Gera o PDF do relatório.
     */
    public function exportar(Request $request)
    {
        $dados = $this->relatorioService->dashboard($request);

        $dados['graficosPdf'] = $request->input('graficos', []);

        $pdf = Pdf::loadView(
            'relatorios.pdf',
            $dados
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Relatorio_Devolucoes_' . now()->format('Ymd_His') . '.pdf'
        );
    }
}
