<?php

namespace App\Imports;

use App\Models\Devolucao;
use App\Services\DevolucaoService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ImportacaoDevolucoes implements ToCollection, WithHeadingRow
{

    private DevolucaoService $service;

    private int $total = 0;

    private int $atualizadas = 0;

    private int $ignoradas = 0;

    private int $naoEncontradas = 0;

    private int $naoRecebidas = 0;

    private array $erros = [];

    public function __construct(DevolucaoService $service)
    {
        $this->service = $service;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $linha) {
            $this->total++;

            $id = (int) ($linha['id'] ?? 0);

            $notaTransferencia = trim((string) ($linha['nota_transferencia'] ?? ''));

            if ($id <= 0) {
                $this->ignoradas++;

                continue;
            }

            if ($notaTransferencia === '') {
                $this->ignoradas++;

                continue;
            }

            $devolucao = Devolucao::find($id);

            if (!$devolucao) {
                $this->naoEncontradas++;

                $this->erros[] = "ID {$id} não encontrado.";

                continue;
            }

            try {
                $this->service->concluirPorImportacao(
                    $devolucao,

                    $notaTransferencia,
                );

                $this->atualizadas++;
            } catch (\RuntimeException $e) {

                $this->naoRecebidas++;

                $this->ignoradas++;

                $this->erros[] = "Pedido {$devolucao->Pedido}: {$e->getMessage()}";

                continue;
            } catch (\Throwable $e) {

                $this->erros[] = "Pedido {$devolucao->Pedido}: {$e->getMessage()}";
            }
        }
    }

    public function total(): int
    {
        return $this->total;
    }

    public function atualizadas(): int
    {
        return $this->atualizadas;
    }

    public function ignoradas(): int
    {
        return $this->ignoradas;
    }

    public function naoEncontradas(): int
    {
        return $this->naoEncontradas;
    }

    public function naoRecebidas(): int
    {
        return $this->naoRecebidas;
    }

    public function erros(): array
    {
        return $this->erros;
    }

    public function resumo(): array
    {
        return [
            'total' => $this->total,

            'atualizadas' => $this->atualizadas,

            'ignoradas' => $this->ignoradas,

            'nao_encontradas' => $this->naoEncontradas,

            'nao_recebidas' => $this->naoRecebidas,

            'erros' => $this->erros,
        ];
    }
}
