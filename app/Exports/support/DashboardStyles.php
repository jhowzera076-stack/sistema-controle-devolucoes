<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DashboardStyles
{
    /**
     * Estilo do título principal.
     */
    public static function tituloPrincipal(): array
    {
        return [

            'font' => [

                'bold' => true,
                'size' => 18,

                'color' => [
                    'rgb' => 'FFFFFF',
                ],

            ],

            'alignment' => [

                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,

            ],

            'fill' => [

                'fillType' => Fill::FILL_SOLID,

                'startColor' => [
                    'rgb' => '0D6EFD',
                ],

            ],

        ];
    }

    /**
     * Estilo dos títulos das seções.
     */
    public static function tituloSecao(): array
    {
        return [

            'font' => [

                'bold' => true,
                'size' => 13,

            ],

            'alignment' => [

                'horizontal' => Alignment::HORIZONTAL_CENTER,

            ],

        ];
    }

    /**
     * Estilo do horário de geração.
     */
    public static function dataGeracao(): array
    {
        return [

            'font' => [

                'italic' => true,

            ],

            'alignment' => [

                'horizontal' => Alignment::HORIZONTAL_RIGHT,

            ],

        ];
    }

    /**
     * Estilo padrão dos cards.
     */
    public static function card(string $cor): array
    {
        return [

            'font' => [

                'bold' => true,
                'size' => 14,

                'color' => [

                    'rgb' => 'FFFFFF',

                ],

            ],

            'alignment' => [

                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,

                'wrapText' => true,

            ],

            'fill' => [

                'fillType' => Fill::FILL_SOLID,

                'startColor' => [

                    'rgb' => $cor,

                ],

            ],

            'borders' => [

                'allBorders' => [

                    'borderStyle' => Border::BORDER_THIN,

                ],

            ],

        ];
    }

    /**
     * Estilo padrão dos cabeçalhos das tabelas auxiliares.
     */
    public static function cabecalhoTabela(): array
    {
        return [

            'font' => [

                'bold' => true,

            ],

            'fill' => [

                'fillType' => Fill::FILL_SOLID,

                'startColor' => [

                    'rgb' => 'D9EAD3',

                ],

            ],

            'borders' => [

                'allBorders' => [

                    'borderStyle' => Border::BORDER_THIN,

                ],

            ],

        ];
    }

    /**
     * Estilo das células das tabelas auxiliares.
     */
    public static function corpoTabela(): array
    {
        return [

            'borders' => [

                'allBorders' => [

                    'borderStyle' => Border::BORDER_THIN,

                ],

            ],

        ];
    }

    /**
 * Estilo do rodapé.
 */
public function footer(
    \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
    string $range
): void {

    $sheet->getStyle($range)->applyFromArray([

        'font' => [

            'size' => 10,

            'color' => [
                'rgb' => '666666',
            ],

        ],

        'alignment' => [

            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,

        ],

    ]);
}
}
