<?php

namespace App\Http\Controllers;

use App\Services\AuditoriaService;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{

    private AuditoriaService $service;

    public function __construct(
        AuditoriaService $service
    ) {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $dados = $this->service->filtrar($request);

        return view('auditoria.index', [

            'auditorias' => $dados['auditorias'],

            'cards' => $dados['cards'],

        ]);
    }
}
