<?php

namespace App\Http\Controllers;

use App\Exports\RelatorioExport;
use App\Services\Relatorios\DashboardBuilderService;
use App\Services\Relatorios\RelatorioPdfService;
use App\Services\Relatorios\RelatorioService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RelatorioController extends Controller
{
    public function __construct(
        private RelatorioService $service,
        private RelatorioPdfService $pdfService,
        private DashboardBuilderService $dashboardBuilderService
    ) {
    }

    /**
     * Tela de relatórios.
     */
    public function index(Request $request)
    {
        return view(
            'relatorios.index',
            $this->service->dashboard($request)
        );
    }

    /**
     * Exportação PDF.
     */
    public function pdf(Request $request)
    {
        return $this->pdfService->exportar($request);
    }
}
