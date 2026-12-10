<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardDataArea
{
    /**
     * Esconde todas as tabelas auxiliares utilizadas pelos gráficos.
     */
    public static function ocultar(Worksheet $sheet): void
    {
        foreach (range('A', 'Q') as $coluna) {

            $sheet
                ->getColumnDimension($coluna)
                ->setVisible(false);

        }

        foreach (range(70, 120) as $linha) {

            $sheet
                ->getRowDimension($linha)
                ->setVisible(false);

        }
    }
}
