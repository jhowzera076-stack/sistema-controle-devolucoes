<?php

namespace App\Services;

use App\Enums\Historico\AcaoHistorico;
use App\Enums\Historico\ModuloHistorico;
use App\Models\ArquivoDevolucao;
use App\Models\Devolucao;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArquivoDevolucaoService
{
    private HistoricoService $historicoService;

    public function __construct(HistoricoService $historicoService)
    {
        $this->historicoService = $historicoService;
    }

    public function listar(int $devolucaoId)
    {
        return ArquivoDevolucao::where('DevolucaoId', $devolucaoId)
            ->orderByDesc('DataUpload')
            ->get();
    }

    public function salvarVarios(Devolucao $devolucao, array $arquivos): array
    {
        $salvos = [];

        foreach ($arquivos as $arquivo) {
            if ($arquivo instanceof UploadedFile) {
                $salvos[] = $this->salvar($devolucao, $arquivo);
            }
        }

        return $salvos;
    }

    public function salvar(
        Devolucao $devolucao,
        UploadedFile $arquivo
    ): ArquivoDevolucao {

        $diretorio = $this->criarDiretorio($devolucao);

        $nomeOriginal = $arquivo->getClientOriginalName();

        $nomeArquivo = $this->gerarNomeArquivo($arquivo);

        $caminho = $arquivo->storeAs(
            $diretorio,
            $nomeArquivo,
            'public'
        );

        $anexo = $this->criarRegistro(
            $devolucao,
            $arquivo,
            $nomeOriginal,
            $nomeArquivo,
            $caminho
        );

        $this->registrarHistorico(
            $devolucao,
            AcaoHistorico::Upload,
            'Upload de anexo',
            "Arquivo '{$nomeOriginal}' anexado."
        );

        return $anexo;
    }

    protected function criarRegistro(
        Devolucao $devolucao,
        UploadedFile $arquivo,
        string $nomeOriginal,
        string $nomeArquivo,
        string $caminho
    ): ArquivoDevolucao {

        return ArquivoDevolucao::create([
            'DevolucaoId'    => $devolucao->Id,
            'NomeArquivo'    => $nomeArquivo,
            'NomeOriginal'   => $nomeOriginal,
            'CaminhoArquivo' => $caminho,
            'TipoArquivo'    => $arquivo->getMimeType(),
            'TamanhoArquivo' => $arquivo->getSize(),
            'UsuarioId'      => Auth::user()?->Id,
            'DataUpload'     => now(),
        ]);
    }

    protected function registrarHistorico(
        Devolucao $devolucao,
        AcaoHistorico $acao,
        string $evento,
        string $observacao
    ): void {

        $this->historicoService->registrar(
            ModuloHistorico::Devolucoes,
            $acao,
            $evento,
            $devolucao->Pedido,
            $devolucao,
            $devolucao->Status,
            $observacao
        );
    }

    protected function criarDiretorio(Devolucao $devolucao): string
    {
        return 'devolucoes/' . $devolucao->Id;
    }

    protected function gerarNomeArquivo(UploadedFile $arquivo): string
    {
        return (string) Str::uuid().'.'.$arquivo->getClientOriginalExtension();
    }

    public function obter(int $arquivoId): ArquivoDevolucao
    {
        return ArquivoDevolucao::findOrFail($arquivoId);
    }

    public function excluir(ArquivoDevolucao $arquivo): void
    {
        if (
            $arquivo->CaminhoArquivo &&
            Storage::disk('public')->exists($arquivo->CaminhoArquivo)
        ) {
            Storage::disk('public')->delete($arquivo->CaminhoArquivo);
        }

        if ($devolucao = Devolucao::find($arquivo->DevolucaoId)) {

            $this->registrarHistorico(
                $devolucao,
                AcaoHistorico::Exclusao,
                'Exclusão de anexo',
                "Arquivo '{$arquivo->NomeOriginal}' removido."
            );
        }

        $arquivo->delete();
    }

    public function existe(ArquivoDevolucao $arquivo): bool
    {
        return Storage::disk('public')->exists($arquivo->CaminhoArquivo);
    }

    public function caminhoFisico(ArquivoDevolucao $arquivo): string
    {
        return Storage::disk('public')->path($arquivo->CaminhoArquivo);
    }

    public function url(ArquivoDevolucao $arquivo): string
    {
        return Storage::disk('public')->url($arquivo->CaminhoArquivo);
    }
}
