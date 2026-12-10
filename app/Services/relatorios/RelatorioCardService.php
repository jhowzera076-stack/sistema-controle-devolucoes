<?php

namespace App\Services\Relatorios;

use App\Enums\StatusDevolucao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RelatorioCardService
{
    public function montar(Builder $query): array
    {
        $total = (clone $query)->count();

        $pendentes = (clone $query)
            ->where('Status', StatusDevolucao::Pendente)
            ->count();

        $recebidas = (clone $query)
            ->where('Status', StatusDevolucao::Recebido)
            ->count();

        $concluidas = (clone $query)
            ->where('Status', StatusDevolucao::Concluido)
            ->count();

        $recebidasHoje = (clone $query)
            ->whereDate('DataRecebido', today())
            ->count();

        $concluidasHoje = (clone $query)
            ->whereDate('DataConcluido', today())
            ->count();

        $marketplaces = (clone $query)
            ->whereNotNull('Marketplace')
            ->distinct()
            ->count('Marketplace');

        $motivos = (clone $query)
            ->distinct()
            ->count('Motivo');

        $fraudes = (clone $query)
            ->where('FraudeConfirmada', true)
            ->count();

        $scoreMedio = round(
            (clone $query)->avg('ScoreRisco') ?? 0,
            1
        );

        $probabilidadeMedia = round(
            (clone $query)->avg('ProbabilidadeFraude') ?? 0,
            1
        );

        $tempoRecebimento = round(
            (clone $query)
                ->whereNotNull('DataRecebido')
                ->select(
                    DB::raw('AVG(TIMESTAMPDIFF(HOUR, DataRegistro, DataRecebido)) as media')
                )
                ->value('media') ?? 0,
            1
        );

        $tempoConclusao = round(
            (clone $query)
                ->whereNotNull('DataConcluido')
                ->select(
                    DB::raw('AVG(TIMESTAMPDIFF(HOUR, DataRecebido, DataConcluido)) as media')
                )
                ->value('media') ?? 0,
            1
        );

        return [

            'total' => $total,

            'pendentes' => $pendentes,

            'recebidas' => $recebidas,

            'concluidas' => $concluidas,

            'recebidasHoje' => $recebidasHoje,

            'concluidasHoje' => $concluidasHoje,

            'marketplaces' => $marketplaces,

            'motivos' => $motivos,

            'fraudes' => $fraudes,

            'scoreMedio' => $scoreMedio,

            'probabilidadeMedia' => $probabilidadeMedia,

            'tempoRecebimento' => $tempoRecebimento,

            'tempoConclusao' => $tempoConclusao,

        ];
    }
}
