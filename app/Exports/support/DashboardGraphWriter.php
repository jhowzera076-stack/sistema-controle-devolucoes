<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardGraphWriter
{
    public static function escrever(
        Worksheet $sheet,
        string $coluna,
        array $dados,
        int $linhaInicial = 70
    ): void {

        $linha = $linhaInicial;

        foreach ($dados as $item) {

            $sheet->setCellValue(
                "{$coluna}{$linha}",
                $item['label'] ?? ''
            );

            $sheet->setCellValue(
                chr(ord($coluna) + 1) . $linha,
                $item['valor'] ?? 0
            );

            $linha++;
        }

        if (empty($dados)) {

            $sheet->setCellValue(
                "{$coluna}{$linhaInicial}",
                'Sem dados'
            );

            $sheet->setCellValue(
                chr(ord($coluna) + 1) . $linhaInicial,
                0
            );
        }
    }
}
