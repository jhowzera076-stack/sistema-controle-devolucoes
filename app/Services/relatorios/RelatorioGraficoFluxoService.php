<?php

namespace App\Services\Relatorios;

use Illuminate\Database\Eloquent\Builder;

class RelatorioGraficoFluxoService
{
    /**
     * Retorna os dados do gráfico de Fluxo.
     */
    public function gerar(Builder $query): array
    {
        $entradas = (clone $query)->count();

        $recebidas = (clone $query)
            ->where('Status', 1)
            ->count();

        $concluidas = (clone $query)
            ->where('Status', 2)
            ->count();

        return [

            [
                'label' => 'Entradas',
                'valor' => $entradas,
            ],

            [
                'label' => 'Recebidas',
                'valor' => $recebidas,
            ],

            [
                'label' => 'Concluídas',
                'valor' => $concluidas,
            ],

        ];
    }
}
