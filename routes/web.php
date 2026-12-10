<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevolucaoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PermissaoController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\ArquivoDevolucaoController;
use App\Http\Controllers\ExportacaoController;
use App\Http\Controllers\ImportacaoController;
use App\Http\Controllers\RelatorioController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::middleware('auth')->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )
        ->middleware('permissao:Dashboard.Visualizar')
        ->name('dashboard');

Route::get(
    '/relatorios',
    [RelatorioController::class, 'index']
)
    ->middleware('permissao:Devolucoes.Visualizar')
    ->name('relatorios.index');

Route::get(
    '/relatorios/excel',
    [RelatorioController::class, 'excel']
)
    ->middleware('permissao:Devolucoes.Visualizar')
    ->name('relatorios.excel');

Route::get(
    '/relatorios/pdf',
    [RelatorioController::class, 'pdf']
)
    ->middleware('permissao:Devolucoes.Visualizar');

Route::post(
    '/relatorios/pdf',
    [RelatorioController::class, 'pdf']
)
    ->middleware('permissao:Devolucoes.Visualizar')
    ->name('relatorios.pdf');

    Route::post(
        '/devolucoes/{devolucao}/receber',
        [DevolucaoController::class, 'receber']
    )
        ->middleware('permissao:Devolucoes.Receber')
        ->name('devolucoes.receber');

    Route::get(
        '/devolucoes/{devolucao}/visualizar',
        [DevolucaoController::class, 'visualizar']
    )
        ->middleware('permissao:Devolucoes.Visualizar')
        ->name('devolucoes.visualizar');

    Route::get(
        '/exportacoes/devolucoes',
        [ExportacaoController::class, 'devolucoes']
    )
        ->middleware('permissao:Devolucoes.Visualizar')
        ->name('exportacoes.devolucoes');

    Route::get(
        '/importacoes/devolucoes',
        [ImportacaoController::class, 'index']
    )
        ->middleware('permissao:Devolucoes.Editar')
        ->name('importacoes.devolucoes');

    Route::post(
        '/importacoes/devolucoes',
        [ImportacaoController::class, 'importar']
    )
        ->middleware('permissao:Devolucoes.Editar')
        ->name('importacoes.devolucoes.importar');

    Route::get(
        '/devolucoes/{devolucao}/anexos',
        [ArquivoDevolucaoController::class, 'index']
    )
        ->middleware('permissao:Devolucoes.Visualizar')
        ->name('devolucoes.anexos.index');

    Route::post(
        '/devolucoes/{devolucao}/anexos',
        [ArquivoDevolucaoController::class, 'store']
    )
        ->middleware('permissao:Devolucoes.Editar')
        ->name('devolucoes.anexos.store');

    Route::get(
        '/anexos/{arquivo}/download',
        [ArquivoDevolucaoController::class, 'download']
    )
        ->middleware('permissao:Devolucoes.Visualizar')
        ->name('devolucoes.anexos.download');

    Route::delete(
        '/anexos/{arquivo}',
        [ArquivoDevolucaoController::class, 'destroy']
    )
        ->middleware('permissao:Devolucoes.Editar')
        ->name('devolucoes.anexos.destroy');

    Route::get(
        '/usuarios/{usuario}/senha',
        [UsuarioController::class, 'senha']
    )
        ->middleware('permissao:Usuarios.Editar')
        ->name('usuarios.senha');

    Route::put(
        '/usuarios/{usuario}/senha',
        [UsuarioController::class, 'salvarSenha']
    )
        ->middleware('permissao:Usuarios.Editar')
        ->name('usuarios.senha.salvar');

    Route::resource(
        'devolucoes',
        DevolucaoController::class
    )
        ->parameters([
            'devolucoes' => 'devolucao',
        ])
        ->middleware('permissao:Devolucoes.Visualizar');

    Route::resource(
        'usuarios',
        UsuarioController::class
    )
        ->middleware('permissao:Usuarios.Visualizar');

Route::get(
    '/usuarios/{usuario}/permissoes',
    [PermissaoController::class, 'edit']
)
    ->middleware('permissao:Usuarios.Editar')
    ->name('usuarios.permissoes.editar');

Route::put(
    '/usuarios/{usuario}/permissoes',
    [PermissaoController::class, 'update']
)
    ->middleware('permissao:Usuarios.Editar')
    ->name('usuarios.permissoes.salvar');

Route::put(
    '/usuarios/{usuario}/permissoes/restaurar',
    [PermissaoController::class, 'restaurar']
)
    ->middleware('permissao:Usuarios.Editar')
    ->name('usuarios.permissoes.restaurar');

    Route::get(
        '/auditoria',
        [AuditoriaController::class, 'index']
    )
        ->middleware('permissao:Auditoria.Visualizar')
        ->name('auditoria.index');

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )
        ->name('logout');

});
