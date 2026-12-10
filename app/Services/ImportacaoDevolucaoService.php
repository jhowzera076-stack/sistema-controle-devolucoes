<?php

namespace App\Services;

use App\Imports\ImportacaoDevolucoes;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;

class ImportacaoDevolucaoService
{

    private DevolucaoService $devolucaoService;

    public function __construct(
        DevolucaoService $devolucaoService
    ) {

        $this->devolucaoService = $devolucaoService;

    }

    public function importar(
        UploadedFile $arquivo
    ): array {

        $importacao = new ImportacaoDevolucoes(

            $this->devolucaoService

        );

        Excel::import(

            $importacao,

            $arquivo

        );

        return $importacao->resumo();

    }
}
