<?php

namespace App\Exports\Support;

use App\DTO\DashboardData;
use App\Exports\Support\Charts\ExcelChartBuilder;
use PhpOffice\PhpSpreadsheet\Chart\Chart;

class DashboardCharts
{
    /**
     * @return Chart[]
     */
    public static function montar(DashboardData $dashboard): array
    {
        $builder = new ExcelChartBuilder();

        return [

            $builder->line(
                'evolucao',
                'Evolução das Devoluções',
                self::intervalo($dashboard, 'A', 'evolucao')[0],
                self::intervalo($dashboard, 'A', 'evolucao')[1],
                'A10',
                'H25'
            ),

            $builder->pie(
                'status',
                'Distribuição por Status',
                self::intervalo($dashboard, 'D', 'status')[0],
                self::intervalo($dashboard, 'D', 'status')[1],
                'A28',
                'D44'
            ),

            $builder->barHorizontal(
                'marketplace',
                'Devoluções por Marketplace',
                self::intervalo($dashboard, 'G', 'marketplace')[0],
                self::intervalo($dashboard, 'G', 'marketplace')[1],
                'E28',
                'H44'
            ),

            $builder->barHorizontal(
                'motivos',
                'Motivos das Devoluções',
                self::intervalo($dashboard, 'J', 'motivos')[0],
                self::intervalo($dashboard, 'J', 'motivos')[1],
                'A47',
                'D63'
            ),

            $builder->column(
                'fluxo',
                'Fluxo das Devoluções',
                self::intervalo($dashboard, 'M', 'fluxo')[0],
                self::intervalo($dashboard, 'M', 'fluxo')[1],
                'E47',
                'H63'
            ),

            $builder->line(
                'tempo',
                'Tempo Médio',
                self::intervalo($dashboard, 'P', 'tempo_medio')[0],
                self::intervalo($dashboard, 'P', 'tempo_medio')[1],
                'A66',
                'H82'
            ),

        ];
    }

    private static function intervalo(
        DashboardData $dashboard,
        string $coluna,
        string $grafico
    ): array {

        $total = max(
            1,
            count($dashboard->grafico($grafico))
        );

        $inicio = 70;
        $fim = $inicio + $total - 1;

        $valor = chr(ord($coluna) + 1);

        return [

            "'Dashboard'!\${$coluna}\${$inicio}:\${$coluna}\${$fim}",

            "'Dashboard'!\${$valor}\${$inicio}:\${$valor}\${$fim}",

        ];
    }
}
