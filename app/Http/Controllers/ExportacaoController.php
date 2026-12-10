<?php

namespace App\Http\Controllers;

use App\Services\ExportacaoDevolucaoService;
use App\Services\ImportacaoDevolucaoService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportacaoController extends Controller
{

    private ExportacaoDevolucaoService $exportacaoService;

    private ImportacaoDevolucaoService $importacaoService;

    public function __construct(
        ExportacaoDevolucaoService $exportacaoService,
        ImportacaoDevolucaoService $importacaoService
    ) {

        $this->exportacaoService = $exportacaoService;

        $this->importacaoService = $importacaoService;

    }

    public function devolucoes(
        Request $request
    ): BinaryFileResponse {

        return $this->exportacaoService
            ->exportar($request);

    }

    public function importar(
        Request $request
    ) {

        $request->validate([

            'arquivo' => [

                'required',

                'file',

                'mimes:xlsx,xls'

            ]

        ]);

        $resultado = $this->importacaoService
            ->importar(
                $request->file('arquivo')
            );

        return redirect()

            ->back()

            ->with(

                'success',

                $resultado

            );

    }
}
