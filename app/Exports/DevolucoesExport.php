<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DevolucoesExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    ShouldAutoSize
{

    private Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function collection()
    {
        return $this->query
            ->orderByDesc('DataRegistro')
            ->get();
    }

    public function headings(): array
    {
        return [

            'ID',

            'Data Registro',

            'Cliente',

            'CPF',

            'Marketplace',

            'Pedido',

            'Nota Fiscal Entrada',

            'Nota Transferência',

            'Status',

            'Motivo',

            'Observação',

            'Data Recebido',

            'Data Concluído',

        ];
    }

    public function map($devolucao): array
    {
        return [

            $devolucao->Id,

            optional($devolucao->DataRegistro)
                ?->format('d/m/Y H:i'),

            $devolucao->Nome,

            $devolucao->CPF,

            $devolucao->Marketplace,

            $devolucao->Pedido,

            $devolucao->NotaFiscalEntrada,

            $devolucao->NotaTransferencia,

            method_exists($devolucao->Status, 'descricao')
                ? $devolucao->Status->descricao()
                : $devolucao->Status,

            $devolucao->Motivo,

            $devolucao->Observacao,

            optional($devolucao->DataRecebido)
                ?->format('d/m/Y H:i'),

            optional($devolucao->DataConcluido)
                ?->format('d/m/Y H:i'),

        ];
    }
}
