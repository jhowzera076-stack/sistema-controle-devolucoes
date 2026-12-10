<?php

namespace App\Http\Controllers;

use App\Services\ImportacaoDevolucaoService;
use Illuminate\Http\Request;

class ImportacaoController extends Controller
{

    private ImportacaoDevolucaoService $service;

    public function __construct(
        ImportacaoDevolucaoService $service
    ) {
        $this->service = $service;
    }

    public function index()
    {
        return view('devolucao.importar');
    }

    public function importar(
        Request $request
    ) {

        $request->validate([

            'arquivo' => [

                'required',

                'file',

                'mimes:xlsx,xls'

            ],

        ]);

        try {

            $resultado = $this->service->importar(

                $request->file('arquivo')

            );

            return redirect()

                ->route('devolucoes.index')

                ->with(

                    'success',

                    "Importação concluída com sucesso.

                    Processadas: {$resultado['total']}

                    Atualizadas: {$resultado['atualizadas']}

                    Ignoradas: {$resultado['ignoradas']}

                    Não encontradas: {$resultado['nao_encontradas']}

                    Não recebidas: {$resultado['nao_recebidas']}"

                )

                ->with(

                    'errosImportacao',

                    $resultado['erros']

                );

        }

        catch (\Throwable $e) {

            return back()

                ->withInput()

                ->withErrors([

                    'arquivo' => $e->getMessage()

                ]);

        }

    }
}
