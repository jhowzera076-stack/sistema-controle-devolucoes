<?php

namespace App\Services;

use App\Models\ArquivoDevolucao;
use App\Models\Devolucao;
use App\Models\ItemDevolucao;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Enums\StatusDevolucao;
use Illuminate\Http\Request;
use App\Services\HistoricoService;
use App\Services\ArquivoDevolucaoService;
use App\Enums\Historico\ModuloHistorico;
use App\Enums\Historico\AcaoHistorico;

class DevolucaoService
{
    private HistoricoService $historicoService;

    private ArquivoDevolucaoService $arquivoService;

    public function __construct(HistoricoService $historicoService, ArquivoDevolucaoService $arquivoService)
    {
        $this->historicoService = $historicoService;

        $this->arquivoService = $arquivoService;
    }

    /**
     * Cria uma nova devolução.
     *
     * @param array $dados Dados já validados pelo FormRequest.
     *
     * @return Devolucao
     */
    public function criar(array $dados): Devolucao
    {
        return DB::transaction(function () use ($dados) {

            $devolucao = Devolucao::create([
                'DataRegistro' => now(),

                'Nome' => $dados['Nome'],

                'CPF' => $dados['CPF'],

                'Pedido' => $dados['Pedido'],

                'Marketplace' => $dados['Marketplace'] ?? null,

                'NotaFiscalEntrada' => $dados['NotaFiscalEntrada'],

                'NotaFiscalSaida' => null,

                'Status' => 0,

                'Tipo' => (int) $dados['Tipo'],

                'Observacao' => $dados['Observacao'] ?? null,

                'Ativo' => true,

                'NotaTransferencia' => null,

                'DataRecebido' => null,

                'DataConcluido' => null,

                'QtdParcial' => 0,

                'QtdDevolvida' => 0,

                'QtdEnviada' => 0,

                'NotaFiscalTroca' => null,

                'Quantidade' => 0,

                'CodigoEcommerce' => null,

                'Motivo' => $dados['Motivo'],

                'ScoreRisco' => 0,

                'NivelRisco' => 'Baixo',

                'FraudeConfirmada' => false,

                'ProbabilidadeFraude' => 0,

                'AprovadaAutomaticamente' => false,
            ]);

            if (!empty($dados['Itens'])) {
                foreach ($dados['Itens'] as $item) {
                    ItemDevolucao::create([
                        'DevolucaoId' => $devolucao->Id,

                        'Descricao' => $item['Descricao'],

                        'Quantidade' => $item['Quantidade'],

                        'Tipo' => $item['Tipo'],
                    ]);
                }
            }

            if (!empty($dados['arquivos'])) {
                $this->arquivoService->salvarVarios(
                    $devolucao,

                    $dados['arquivos'],
                );
            }

            $this->historicoService->registrar(
                modulo: ModuloHistorico::Devolucoes,

                acao: AcaoHistorico::Cadastro,

                evento: 'Cadastro de Devolução',

                registro: $devolucao->Pedido,

                observacao: "Pedido {$devolucao->Pedido} cadastrado.",

                devolucao: $devolucao,

                status: $devolucao->Status,
            );

            return $devolucao;
        });
    }

    public function montarQuery(Request $request)
    {
        $query = Devolucao::query();

        if ($request->filled('nome')) {
            $query->where('Nome', 'like', '%' . $request->nome . '%');
        }

        if ($request->filled('pedido')) {
            $query->where('Pedido', 'like', '%' . $request->pedido . '%');
        }

        if ($request->filled('cpf')) {
            $query->where('CPF', 'like', '%' . $request->cpf . '%');
        }

        if ($request->filled('marketplace')) {

    $query->where(
        'Marketplace',
        'like',
        '%' . $request->marketplace . '%'
    );

}

        if ($request->filled('status')) {
            $query->where('Status', (int) $request->status);
        }

        if ($request->filled('notaFiscal')) {
            $query->where('NotaFiscalEntrada', 'like', '%' . $request->notaFiscal . '%');
        }

        if ($request->filled('notaTransferencia')) {
            $query->where('NotaTransferencia', 'like', '%' . $request->notaTransferencia . '%');
        }

        if ($request->filled('dataInicio')) {
            $query->whereDate('DataRegistro', '>=', $request->dataInicio);
        }

        if ($request->filled('dataFim')) {
            $query->whereDate('DataRegistro', '<=', $request->dataFim);
        }

        if ($request->filled('filtroSla')) {
            switch ($request->filtroSla) {
                case 'verde':
                    $query->whereDate('DataRegistro', '>=', now()->subDays(3));

                    break;

                case 'amarelo':
                    $query->whereBetween('DataRegistro', [now()->subDays(7), now()->subDays(4)]);

                    break;

                case 'vermelho':
                    $query->whereDate('DataRegistro', '<', now()->subDays(7));

                    break;
            }
        }

        return $query;
    }

    public function filtrar(Request $request)
    {
        return $this->montarQuery($request)->orderByDesc('Id')->paginate(15)->withQueryString();
    }

    public function receber(Devolucao $devolucao): void
    {
        DB::transaction(function () use ($devolucao) {
            $devolucao->update([
                'Status' => StatusDevolucao::Recebido,

                'DataRecebido' => now(),
            ]);

            $this->historicoService->registrar(
                modulo: ModuloHistorico::Devolucoes,

                acao: AcaoHistorico::Recebimento,

                evento: 'Recebimento da Devolução',

                registro: $devolucao->Pedido,

                observacao: "Pedido {$devolucao->Pedido} recebido.",

                devolucao: $devolucao,

                status: $devolucao->Status,
            );
        });
    }

    public function atualizar(Devolucao $devolucao, array $dados): void
    {
        DB::transaction(function () use ($devolucao, $dados) {

if (
    !empty($dados['NotaTransferencia']) &&
    $devolucao->Status != StatusDevolucao::Recebido &&
    $devolucao->Status != StatusDevolucao::Concluido
) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'NotaTransferencia' => 'A devolução precisa estar como Recebida antes de ser concluída.',
    ]);
}

            $devolucao->update([
                'Nome' => $dados['Nome'],

                'CPF' => $dados['CPF'],

                'Pedido' => $dados['Pedido'],

                'Marketplace' => $dados['Marketplace'] ?? null,

                'NotaFiscalEntrada' => $dados['NotaFiscalEntrada'],

                'NotaTransferencia' => $dados['NotaTransferencia'] ?? null,

                'Tipo' => (int) $dados['Tipo'],

                'Motivo' => $dados['Motivo'],

                'Observacao' => $dados['Observacao'] ?? null,
            ]);

            if (!empty($dados['NotaTransferencia']) && $devolucao->Status != StatusDevolucao::Concluido) {
                $devolucao->update([
                    'Status' => StatusDevolucao::Concluido,

                    'DataConcluido' => now(),
                ]);

                $this->historicoService->registrar(
                    modulo: ModuloHistorico::Devolucoes,

                    acao: AcaoHistorico::Conclusao,

                    evento: 'Conclusão Automática',

                    registro: $devolucao->Pedido,

                    observacao: "Nota de Transferência {$dados['NotaTransferencia']} informada. Devolução concluída automaticamente.",

                    devolucao: $devolucao,

                    status: $devolucao->Status,
                );
            }

            $this->atualizarItens(
                $devolucao,

                $dados,
            );

            if (!empty($dados['arquivos'])) {
                $this->arquivoService->salvarVarios(
                    $devolucao,

                    $dados['arquivos'],
                );
            }

            $this->historicoService->registrar(
                modulo: ModuloHistorico::Devolucoes,

                acao: AcaoHistorico::Alteracao,

                evento: 'Alteração da Devolução',

                registro: $devolucao->Pedido,

                observacao: "Pedido {$devolucao->Pedido} alterado.",

                devolucao: $devolucao,

                status: $devolucao->Status,
            );
        });
    }

    private function atualizarItens(Devolucao $devolucao, array $dados): void
    {
        ItemDevolucao::where(
            'DevolucaoId',

            $devolucao->Id,
        )->delete();

        if (empty($dados['Itens'])) {
            return;
        }

        foreach ($dados['Itens'] as $item) {
            ItemDevolucao::create([
                'DevolucaoId' => $devolucao->Id,

                'Descricao' => $item['Descricao'],

                'Quantidade' => $item['Quantidade'],

                'Tipo' => $item['Tipo'],
            ]);
        }
    }

    public function obterDashboard(): array
    {
        $devolucoes = Devolucao::query();

        $total = (clone $devolucoes)->count();

        $pendentes = (clone $devolucoes)->where('Status', StatusDevolucao::Pendente)->count();

        $recebidos = (clone $devolucoes)->where('Status', StatusDevolucao::Recebido)->count();

        $concluidas = (clone $devolucoes)->where('Status', StatusDevolucao::Concluido)->count();

        $atrasadas = (clone $devolucoes)->get()->filter(fn($d) => $d->dias_abertos > 5)->count();

        $tempoMedio = (clone $devolucoes)
            ->whereNotNull('DataConcluido')
            ->get()
            ->avg(function ($d) {
                return $d->DataRegistro ? $d->DataRegistro->diffInDays($d->DataConcluido) : 0;
            });

        return [
            'total' => $total,

            'pendentes' => $pendentes,

            'recebidos' => $recebidos,

            'concluidas' => $concluidas,

            'atrasadas' => $atrasadas,

            'tempoMedio' => round($tempoMedio ?? 0),

            // Implementaremos depois
            'totalMesAnterior' => 0,
            'trendTotal' => 0,
        ];
    }

    public function concluirPorImportacao(Devolucao $devolucao, string $notaTransferencia): void
    {

        if ($devolucao->Status !== StatusDevolucao::Recebido) {
            throw new \RuntimeException('A devolução ainda não foi recebida.');
        }

        if ($devolucao->Status === StatusDevolucao::Concluido) {
            return;
        }

        DB::transaction(function () use ($devolucao, $notaTransferencia) {
            $devolucao->update([
                'NotaTransferencia' => $notaTransferencia,

                'Status' => StatusDevolucao::Concluido,

                'DataConcluido' => now(),
            ]);

            $this->historicoService->registrar(
                modulo: ModuloHistorico::Devolucoes,

                acao: AcaoHistorico::Conclusao,

                evento: 'Conclusão por Importação',

                registro: $devolucao->Pedido,

                observacao: "Nota de Transferência {$notaTransferencia} importada automaticamente.",

                devolucao: $devolucao,

                status: $devolucao->Status,
            );
        });
    }

public function excluir(Devolucao $devolucao): void
{
    DB::transaction(function () use ($devolucao) {

        // Remove os anexos do banco
        ArquivoDevolucao::where(
            'DevolucaoId',
            $devolucao->Id
        )->delete();

        // Remove os itens
        ItemDevolucao::where(
            'DevolucaoId',
            $devolucao->Id
        )->delete();

        // Registra o histórico
        $this->historicoService->registrar(
            modulo: ModuloHistorico::Devolucoes,

            acao: AcaoHistorico::Exclusao,

            evento: 'Exclusão da Devolução',

            registro: $devolucao->Pedido,

            observacao: "Pedido {$devolucao->Pedido} excluído.",

            devolucao: $devolucao,

            status: $devolucao->Status,
        );

        // Remove a devolução
        $devolucao->delete();
    });
}
}
