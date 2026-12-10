<?php

namespace App\Exports\Sheets;

use App\DTO\DashboardData;
use App\Exports\Support\DashboardCards;
use App\Exports\Support\DashboardCharts;
use App\Exports\Support\DashboardFooter;
use App\Exports\Support\DashboardGraficos;
use App\Exports\Support\DashboardHeader;
use App\Exports\Support\DashboardLayout;
use App\Exports\Support\DashboardStyles;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCharts;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use App\Exports\Support\DashboardDataArea;
use App\Exports\Support\DashboardResumo;

class DashboardSheet implements FromArray, WithEvents, WithCharts
{
    /**
     * @var Chart[]
     */
    private array $charts = [];

    public function __construct(
        private readonly DashboardData $dashboard
    ) {
        $this->charts = DashboardCharts::montar(
            $this->dashboard
        );
    }

    public function array(): array
    {
        return [];
    }

    /**
     * @return Chart[]
     */
    public function charts(): array
    {
        return $this->charts;
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                DashboardLayout::aplicar(
                    $sheet
                );

                DashboardHeader::montar(
                    $sheet,
                    $this->dashboard
                );

                DashboardCards::montar(
                    $sheet,
                    $this->dashboard
                );

                DashboardResumo::montar(
                    $sheet,
                    $this->dashboard
                );

                DashboardGraficos::escrever(
                    $sheet,
                    $this->dashboard
                );

                DashboardDataArea::ocultar(
                    $sheet
                );

                (new DashboardFooter(
                    new DashboardStyles()
                ))->render(
                    $sheet,
                    $this->dashboard
                );
            }

        ];
    }
}
