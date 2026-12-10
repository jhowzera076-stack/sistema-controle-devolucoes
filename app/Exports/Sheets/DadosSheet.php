<?php

namespace App\Exports\Sheets;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DadosSheet implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{
    use Exportable;

    public function __construct(
        private Builder $query
    ) {
    }

    /**
     * Consulta utilizada na exportação.
     */
    public function query(): Builder
    {
        return $this->query;
    }

    /**
     * Cabeçalho da planilha.
     */
    public function headings(): array
    {
        return [

            'Data',

            'Cliente',

            'Pedido',

            'Marketplace',

            'Nota Fiscal Entrada',

            'Nota Fiscal Saída',

            'Nota Transferência',

            'Status',

        ];
    }

    /**
     * Mapeamento das linhas.
     */
    public function map($devolucao): array
    {
        return [

            optional($devolucao->DataRegistro)?->format('d/m/Y'),

            $devolucao->Nome,

            $devolucao->Pedido,

            $devolucao->Marketplace,

            $devolucao->NotaFiscalEntrada,

            $devolucao->NotaFiscalSaida,

            $devolucao->NotaTransferencia,

            $devolucao->status_descricao,

        ];
    }
}
