<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardCards
{
    /**
     * Monta os cards de indicadores.
     */
    public static function montar(
        Worksheet $sheet,
        DashboardData $dashboard
    ): void {

        $cards = [

            [
                'range' => 'A5:B8',
                'titulo' => 'TOTAL',
                'valor' => $dashboard->total,
                'cor' => '0D6EFD',
            ],

            [
                'range' => 'C5:D8',
                'titulo' => 'PENDENTES',
                'valor' => $dashboard->pendentes,
                'cor' => 'FFC107',
            ],

            [
                'range' => 'E5:F8',
                'titulo' => 'RECEBIDAS',
                'valor' => $dashboard->recebidas,
                'cor' => '0DCAF0',
            ],

            [
                'range' => 'G5:H8',
                'titulo' => 'CONCLUÍDAS',
                'valor' => $dashboard->concluidas,
                'cor' => '198754',
            ],

        ];

        foreach ($cards as $card) {

            $sheet->mergeCells($card['range']);

            $celula = explode(':', $card['range'])[0];

            $sheet->setCellValue(
                $celula,
                "{$card['titulo']}\n\n{$card['valor']}"
            );

            $sheet
                ->getStyle($card['range'])
                ->applyFromArray(
                    DashboardStyles::card($card['cor'])
                );
        }
    }
}
