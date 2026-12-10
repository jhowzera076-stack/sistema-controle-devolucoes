<?php

namespace App\Services\Relatorios;

use Illuminate\Database\Eloquent\Builder;

class RelatorioTabelaService
{
    public function montar(Builder $query)
    {
        return (clone $query)
            ->latest('Id')
            ->paginate(20)
            ->withQueryString();
    }
}
