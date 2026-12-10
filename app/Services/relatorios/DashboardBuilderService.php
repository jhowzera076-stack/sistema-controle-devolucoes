<?php

namespace App\Services\Relatorios;

use App\DTO\DashboardData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DashboardBuilderService
{
    /**
     * Monta todos os dados necessários para o Dashboard do Excel.
     *
     * @param array<string,array<int,array{label:string,valor:int|float}>> $graficos
     */
    public function build(
        Builder $query,
        array $graficos = [],
        ?string $logo = null
    ): DashboardData {

        return new DashboardData(

            total: $this->total($query),

            pendentes: $this->pendentes($query),

            recebidas: $this->recebidas($query),

            concluidas: $this->concluidas($query),

            usuario: $this->usuario(),

            logo: $logo,

            graficos: $graficos

        );
    }

    /**
     * Total de devoluções.
     */
    private function total(Builder $query): int
    {
        return (clone $query)->count();
    }

    /**
     * Pendentes.
     */
    private function pendentes(Builder $query): int
    {
        return (clone $query)
            ->where('Status', 0)
            ->count();
    }

    /**
     * Recebidas.
     */
    private function recebidas(Builder $query): int
    {
        return (clone $query)
            ->where('Status', 1)
            ->count();
    }

    /**
     * Concluídas.
     */
    private function concluidas(Builder $query): int
    {
        return (clone $query)
            ->where('Status', 2)
            ->count();
    }

    /**
     * Usuário responsável pela geração.
     */
    private function usuario(): ?string
    {
        return Auth::user()?->Nome
            ?? Auth::user()?->name
            ?? Auth::user()?->nome
            ?? null;
    }
}
