<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardHeader
{
    public static function montar(
        Worksheet $sheet,
        DashboardData $dashboard
    ): void {

        if (
            $dashboard->logo !== null &&
            file_exists($dashboard->logo)
        ) {

            $drawing = new Drawing();

            $drawing->setPath($dashboard->logo);

            $drawing->setCoordinates('A1');

            $drawing->setHeight(55);

            $drawing->setWorksheet($sheet);

        }

        $sheet->mergeCells('A1:H2');

        $sheet->setCellValue(
            'A1',
            'RELATÓRIO EXECUTIVO DE DEVOLUÇÕES'
        );

        $sheet
            ->getStyle('A1')
            ->applyFromArray(
                DashboardStyles::tituloPrincipal()
            );

        if (!empty($dashboard->usuario)) {

            $sheet->setCellValue(
                'A3',
                'Usuário: '.$dashboard->usuario
            );

        }

        $sheet->setCellValue(
            'H3',
            'Gerado em: '.now()->format('d/m/Y H:i')
        );

        $sheet
            ->getStyle('H3')
            ->applyFromArray(
                DashboardStyles::dataGeracao()
            );
    }
}
