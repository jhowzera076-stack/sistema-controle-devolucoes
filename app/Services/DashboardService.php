<?php

namespace App\Services;

use App\Enums\StatusDevolucao;
use App\Models\Auditoria;
use App\Models\Devolucao;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardService
{

    public function dados(): array
    {
        return [

            'cards' => $this->cards(),

            'evolucaoDiaria' => $this->evolucaoDiaria(),

            'comparacaoMensal' => $this->comparacaoMensal(),

            'rankingMarketplace' => $this->rankingMarketplace(),

            'rankingMotivos' => $this->rankingMotivos(),

            'atividades' => $this->ultimasAtividades(),

        ];
    }

    public function cards(): array
    {
        return [

            'total' => Devolucao::count(),

            'pendentes' => Devolucao::where(
                'Status',
                StatusDevolucao::Pendente
            )->count(),

            'recebidas' => Devolucao::where(
                'Status',
                StatusDevolucao::Recebido
            )->count(),

            'concluidas' => Devolucao::where(
                'Status',
                StatusDevolucao::Concluido
            )->count(),

        ];
    }

    public function evolucaoDiaria(): Collection
    {
        return Devolucao::query()

            ->selectRaw('DATE(DataRegistro) as data')
            ->selectRaw('COUNT(*) as total')

            ->whereDate(
                'DataRegistro',
                '>=',
                Carbon::now()->subDays(30)
            )

            ->groupByRaw('DATE(DataRegistro)')

            ->orderBy('data')

            ->get();
    }

public function comparacaoMensal(): array
{
    $mesAtual = Carbon::now();

    $mesAnterior = Carbon::now()->subMonth();

    $atual = Devolucao::query()

        ->whereYear(
            'DataRegistro',
            $mesAtual->year
        )

        ->whereMonth(
            'DataRegistro',
            $mesAtual->month
        )

        ->count();

    $anterior = Devolucao::query()

        ->whereYear(
            'DataRegistro',
            $mesAnterior->year
        )

        ->whereMonth(
            'DataRegistro',
            $mesAnterior->month
        )

        ->count();

    return [

        'atual' => $atual,

        'anterior' => $anterior,

    ];
}

    public function rankingMarketplace(): Collection
    {
        return Devolucao::query()

            ->selectRaw('Marketplace')

            ->selectRaw('COUNT(*) total')

            ->groupBy('Marketplace')

            ->orderByDesc('total')

            ->limit(10)

            ->get();
    }

    public function rankingMotivos(): Collection
    {
        return Devolucao::query()

            ->selectRaw('Motivo')

            ->selectRaw('COUNT(*) total')

            ->whereNotNull('Motivo')

            ->groupBy('Motivo')

            ->orderByDesc('total')

            ->limit(10)

            ->get();
    }

    public function ultimasAtividades(
        int $limite = 8
    ): Collection
    {
        return Auditoria::query()

            ->orderByDesc('DataRegistro')

            ->limit($limite)

            ->get();
    }
}
