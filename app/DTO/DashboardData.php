<?php

namespace App\DTO;

class DashboardData
{
    /**
     * @param array<string,array<int,array{label:string,valor:int|float}>> $graficos
     */
    public function __construct(
        public readonly int $total,
        public readonly int $pendentes,
        public readonly int $recebidas,
        public readonly int $concluidas,

        public readonly ?string $usuario = null,
        public readonly ?string $logo = null,

        public readonly array $graficos = []
    ) {
    }

    /**
     * Retorna os indicadores dos cards.
     *
     * @return array{
     *     total:int,
     *     pendentes:int,
     *     recebidas:int,
     *     concluidas:int
     * }
     */
    public function indicadores(): array
    {
        return [

            'total' => $this->total,

            'pendentes' => $this->pendentes,

            'recebidas' => $this->recebidas,

            'concluidas' => $this->concluidas,

        ];
    }

    /**
     * Retorna os dados de um gráfico.
     *
     * @return array<int,array{label:string,valor:int|float}>
     */
    public function grafico(string $nome): array
    {
        return $this->graficos[$nome] ?? [];
    }

    /**
     * Verifica se o gráfico possui dados.
     */
    public function possuiGrafico(string $nome): bool
    {
        return !empty($this->grafico($nome));
    }

    /**
     * Retorna todos os gráficos.
     *
     * @return array<string,array<int,array{label:string,valor:int|float}>>
     */
    public function todosGraficos(): array
    {
        return $this->graficos;
    }
}
