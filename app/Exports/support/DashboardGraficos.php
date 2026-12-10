<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardGraficos
{
    /**
     * Escreve todas as tabelas auxiliares utilizadas pelos gráficos.
     */
    public static function escrever(
        Worksheet $sheet,
        DashboardData $dashboard
    ): void {

        $graficos = [
            'A' => 'evolucao',
            'D' => 'status',
            'G' => 'marketplace',
            'J' => 'motivos',
            'M' => 'fluxo',
            'P' => 'tempo_medio',
        ];

        foreach ($graficos as $coluna => $grafico) {

            self::escreverGrafico(
                $sheet,
                $coluna,
                70,
                $dashboard->grafico($grafico)
            );

        }
    }

    /**
     * Escreve uma tabela auxiliar.
     *
     * @param array<int,array{label:string,valor:int|float}> $dados
     */
    private static function escreverGrafico(
        Worksheet $sheet,
        string $coluna,
        int $linhaInicial,
        array $dados
    ): void {

        if (empty($dados)) {

            $sheet->setCellValue(
                $coluna.$linhaInicial,
                'Sem dados'
            );

            $sheet->setCellValue(
                chr(ord($coluna) + 1).$linhaInicial,
                0
            );

            return;
        }

        $linha = $linhaInicial;

        foreach ($dados as $item) {

            $sheet->setCellValue(
                $coluna.$linha,
                $item['label']
            );

            $sheet->setCellValue(
                chr(ord($coluna) + 1).$linha,
                $item['valor']
            );

            $linha++;

        }
    }
}
