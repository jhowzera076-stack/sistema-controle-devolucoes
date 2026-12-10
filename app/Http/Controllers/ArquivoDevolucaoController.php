<?php

namespace App\Http\Controllers;

use App\Models\ArquivoDevolucao;
use App\Models\Devolucao;
use App\Services\ArquivoDevolucaoService;
use Illuminate\Http\Request;

class ArquivoDevolucaoController extends Controller
{

    private ArquivoDevolucaoService $service;

    public function __construct(
        ArquivoDevolucaoService $service
    ) {
        $this->service = $service;
    }

public function index(
    Devolucao $devolucao
) {

    $arquivos = $this->service->listar($devolucao->Id);

    return view(

        'devolucao.partials.modal.lista-anexos',

        compact('arquivos')

    );

}

    public function store(
        Request $request,
        Devolucao $devolucao
    ) {

        $request->validate([

            'arquivos' => [

                'required',

                'array',

                'min:1'

            ],

            'arquivos.*' => [

                'file',

                'max:20480',

                'mimes:pdf,jpg,jpeg,png,webp,xls,xlsx,doc,docx'

            ]

        ]);

        $this->service->salvarVarios(

            $devolucao,

            $request->file('arquivos')

        );

        return response()->json([

            'success' => true,

            'message' => 'Arquivo(s) anexado(s) com sucesso.'

        ]);

    }

    public function download(
        ArquivoDevolucao $arquivo
    ) {

        if (!$this->service->existe($arquivo)) {

            abort(404);

        }

        return response()->download(

            $this->service->caminhoFisico($arquivo),

            $arquivo->NomeOriginal

        );

    }

    public function destroy(
        ArquivoDevolucao $arquivo
    ) {

        $this->service->excluir($arquivo);

        return response()->json([

            'success' => true,

            'message' => 'Arquivo removido com sucesso.'

        ]);

    }
}
