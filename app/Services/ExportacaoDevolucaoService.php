<?php

namespace App\Services;

use App\Exports\DevolucoesExport;
use App\Models\Devolucao;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportacaoDevolucaoService
{

    public function exportar(
        Request $request
    ): BinaryFileResponse {

        $query = Devolucao::query();

        if ($request->filled('nome')) {

            $query->where(
                'Nome',
                'like',
                '%' . $request->nome . '%'
            );
        }

        if ($request->filled('pedido')) {

            $query->where(
                'Pedido',
                'like',
                '%' . $request->pedido . '%'
            );
        }

        if ($request->filled('cpf')) {

            $query->where(
                'CPF',
                'like',
                '%' . $request->cpf . '%'
            );
        }

        if ($request->filled('marketplace')) {

            $query->where(
                'Marketplace',
                $request->marketplace
            );
        }

        if ($request->filled('status')) {

            $query->where(
                'Status',
                (int) $request->status
            );
        }

        if ($request->filled('notaFiscal')) {

            $query->where(
                'NotaFiscalEntrada',
                'like',
                '%' . $request->notaFiscal . '%'
            );
        }

        if ($request->filled('notaTransferencia')) {

            $query->where(
                'NotaTransferencia',
                'like',
                '%' . $request->notaTransferencia . '%'
            );
        }

        if ($request->filled('dataInicio')) {

            $query->whereDate(
                'DataRegistro',
                '>=',
                $request->dataInicio
            );
        }

        if ($request->filled('dataFim')) {

            $query->whereDate(
                'DataRegistro',
                '<=',
                $request->dataFim
            );
        }

        if ($request->filled('filtroSla')) {

            switch ($request->filtroSla) {

                case 'verde':

                    $query->whereDate(
                        'DataRegistro',
                        '>=',
                        now()->subDays(3)
                    );

                    break;

                case 'amarelo':

                    $query->whereBetween(
                        'DataRegistro',
                        [
                            now()->subDays(7),
                            now()->subDays(4)
                        ]
                    );

                    break;

                case 'vermelho':

                    $query->whereDate(
                        'DataRegistro',
                        '<',
                        now()->subDays(7)
                    );

                    break;
            }
        }

        return Excel::download(

            new DevolucoesExport($query),

            'Devolucoes_' . now()->format('Ymd_His') . '.xlsx'

        );
    }
}
