<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardFooter
{
    public function __construct(
        private readonly DashboardStyles $styles
    ) {
    }

    /**
     * Renderiza o rodapé do Dashboard.
     */
    public function render(
        Worksheet $sheet,
        DashboardData $dashboard
    ): void {

        $sheet->mergeCells('A63:H63');
        $sheet->mergeCells('A64:H64');

        $sheet->setCellValue(
            'A63',
            'Relatório gerado automaticamente pelo Sistema de Controle de Devoluções'
        );

        $sheet->setCellValue(
            'A64',
            sprintf(
                'Gerado em %s%s',
                Carbon::now()->format('d/m/Y H:i:s'),
                $dashboard->usuario
                    ? ' • Usuário: ' . $dashboard->usuario
                    : ''
            )
        );

        $this->styles->footer(
            $sheet,
            'A63:H64'
        );

        $sheet->getRowDimension(63)
            ->setRowHeight(20);

        $sheet->getRowDimension(64)
            ->setRowHeight(18);

        $footer = '&LControle de Devoluções'
            . '&CPágina &P de &N'
            . '&R'
            . Carbon::now()->format('d/m/Y H:i');

        $sheet->getHeaderFooter()->setOddFooter($footer);
        $sheet->getHeaderFooter()->setEvenFooter($footer);
    }
}
