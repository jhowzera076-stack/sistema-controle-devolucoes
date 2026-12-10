<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDevolucaoRequest;
use App\Http\Requests\UpdateDevolucaoRequest;
use App\Models\Devolucao;
use App\Services\DevolucaoService;
use Illuminate\Http\Request;

class DevolucaoController extends Controller
{
    /**
     * Service responsável pelas regras de negócio.
     */
    private DevolucaoService $service;

    public function __construct(DevolucaoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $devolucoes = $this->service->filtrar($request);

        $dashboard = $this->service->obterDashboard();

        return view(
            'devolucao.index',
            compact(
                'devolucoes',
                'dashboard'
            )
        );
    }

    public function visualizar(Devolucao $devolucao)
    {
        $devolucao->load([
            'itens',
            'arquivos',
            'historicos',
        ]);

        return view(
            'devolucao.partials.modal.conteudo-visualizacao',
            compact('devolucao')
        );
    }

    public function create()
    {
        return view('devolucao.create');
    }

    public function store(StoreDevolucaoRequest $request)
    {
        $this->service->criar(
            $request->validated()
        );

        return redirect()
            ->route('devolucoes.index')
            ->with(
                'success',
                'Devolução cadastrada com sucesso.'
            );
    }

    public function show(Devolucao $devolucao)
    {
        return view(
            'devolucao.show',
            compact('devolucao')
        );
    }

    public function edit(Devolucao $devolucao)
    {
        $devolucao->load([
            'itens',
            'arquivos'
        ]);

        return view(
            'devolucao.edit',
            compact('devolucao')
        );
    }

    public function update(
        UpdateDevolucaoRequest $request,
        Devolucao $devolucao
    )
    {

        $this->service->atualizar(

            $devolucao,

            $request->validated()

        );

        return redirect()
            ->route('devolucoes.index')
            ->with(
                'success',
                'Devolução atualizada com sucesso.'
            );

    }

    public function receber(Devolucao $devolucao)
    {
        $this->service->receber($devolucao);

        return redirect()
            ->route('devolucoes.index')
            ->with(
                'success',
                'Devolução recebida com sucesso.'
            );
    }

    public function destroy(Devolucao $devolucao)
    {
        $this->service->excluir($devolucao);

        return redirect()
            ->route('devolucoes.index')
            ->with(
                'success',
                'Devolução excluída com sucesso.'
            );
    }
}
