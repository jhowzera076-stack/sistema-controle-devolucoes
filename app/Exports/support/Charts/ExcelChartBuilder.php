<?php

namespace App\Exports\Support\Charts;

use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;

class ExcelChartBuilder
{
    public function bar(
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight
    ): Chart {
        return $this->build(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            $name,
            $title,
            $labels,
            $values,
            $topLeft,
            $bottomRight,
            DataSeries::DIRECTION_COL
        );
    }

    public function column(
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight
    ): Chart {
        return $this->build(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            $name,
            $title,
            $labels,
            $values,
            $topLeft,
            $bottomRight,
            DataSeries::DIRECTION_COL
        );
    }

    public function barHorizontal(
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight
    ): Chart {
        return $this->build(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_CLUSTERED,
            $name,
            $title,
            $labels,
            $values,
            $topLeft,
            $bottomRight,
            DataSeries::DIRECTION_BAR
        );
    }

    public function pie(
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight
    ): Chart {
        return $this->build(
            DataSeries::TYPE_PIECHART,
            null,
            $name,
            $title,
            $labels,
            $values,
            $topLeft,
            $bottomRight
        );
    }

    public function line(
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight
    ): Chart {
        return $this->build(
            DataSeries::TYPE_LINECHART,
            DataSeries::GROUPING_STANDARD,
            $name,
            $title,
            $labels,
            $values,
            $topLeft,
            $bottomRight
        );
    }

    private function build(
        string $type,
        ?string $grouping,
        string $name,
        string $title,
        string $labels,
        string $values,
        string $topLeft,
        string $bottomRight,
        ?string $direction = null
    ): Chart {

        $plot = new DataSeries(
            plotType: $type,
            plotGrouping: $grouping,
            plotOrder: [0],

            plotLabel: [
                new DataSeriesValues(
                    DataSeriesValues::DATASERIES_TYPE_STRING,
                    '"' . $title . '"',
                    null,
                    1
                )
            ],

            plotCategory: [
                new DataSeriesValues(
                    DataSeriesValues::DATASERIES_TYPE_STRING,
                    $labels
                )
            ],

            plotValues: [
                new DataSeriesValues(
                    DataSeriesValues::DATASERIES_TYPE_NUMBER,
                    $values
                )
            ]
        );

        if ($direction !== null) {
            $plot->setPlotDirection($direction);
        }

        $plotArea = new PlotArea(
            null,
            [$plot]
        );

        $chart = new Chart(
            $name,
            new Title($title),
            new Legend(
                Legend::POSITION_RIGHT
            ),
            $plotArea
        );

        $chart->setTopLeftPosition($topLeft);
        $chart->setBottomRightPosition($bottomRight);

        $chart->setPlotVisibleOnly(true);
        $chart->setDisplayBlanksAs('gap');

        return $chart;
    }
}
