<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardLayout
{
    /**
     * Configura o layout base da planilha.
     */
    public static function aplicar(Worksheet $sheet): void
    {
        $sheet->setTitle('Dashboard');

        $sheet->freezePane('A4');

        $sheet->setShowGridLines(false);

        $sheet->getSheetView()->setZoomScale(90);

        $sheet->getDefaultRowDimension()
            ->setRowHeight(24);

        $sheet->getPageMargins()->setTop(0.30);
        $sheet->getPageMargins()->setBottom(0.30);
        $sheet->getPageMargins()->setLeft(0.30);
        $sheet->getPageMargins()->setRight(0.30);

        foreach (range('A', 'H') as $coluna) {

            $sheet->getColumnDimension($coluna)
                ->setWidth(20);

        }
    }
}
