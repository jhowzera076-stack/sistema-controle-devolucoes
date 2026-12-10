<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardResumo
{
    public static function montar(
        Worksheet $sheet,
        DashboardData $dashboard
    ): void {

        $cards = $dashboard->cards();

        $sheet->setCellValue('J2', 'Resumo Executivo');

        $sheet->setCellValue('J4', 'Total de devoluções');
        $sheet->setCellValue('K4', $cards['total'] ?? 0);

        $sheet->setCellValue('J5', 'Pendentes');
        $sheet->setCellValue('K5', $cards['pendente'] ?? 0);

        $sheet->setCellValue('J6', 'Recebidas');
        $sheet->setCellValue('K6', $cards['recebido'] ?? 0);

        $sheet->setCellValue('J7', 'Concluídas');
        $sheet->setCellValue('K7', $cards['concluido'] ?? 0);

        $sheet->setCellValue('J8', 'Usuário');
        $sheet->setCellValue('K8', $dashboard->usuario());
    }
}
