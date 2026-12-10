<?php

namespace App\Exports;

use App\DTO\DashboardData;
use App\Exports\Sheets\DadosSheet;
use App\Exports\Sheets\DashboardSheet;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RelatorioExport implements WithMultipleSheets
{
    public function __construct(
        private readonly Builder $query,
        private readonly DashboardData $dashboard
    ) {
    }

    /**
     * Retorna todas as planilhas do arquivo Excel.
     */
    public function sheets(): array
    {
        return [

            new DadosSheet(
                clone $this->query
            ),

            new DashboardSheet(
                $this->dashboard
            ),

        ];
    }
}
