<?php

namespace App\Services\Relatorios;

use App\Models\Devolucao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class RelatorioFiltroService
{
    public function query(Request $request): Builder
    {
        $query = Devolucao::query();

        if ($request->filled('dataInicio')) {
            $query->whereDate('DataRegistro', '>=', $request->dataInicio);
        }

        if ($request->filled('dataFim')) {
            $query->whereDate('DataRegistro', '<=', $request->dataFim);
        }

        if ($request->filled('status')) {
            $query->where('Status', $request->status);
        }

        if ($request->filled('marketplace')) {
            $query->where('Marketplace', $request->marketplace);
        }

        return $query;
    }
}
