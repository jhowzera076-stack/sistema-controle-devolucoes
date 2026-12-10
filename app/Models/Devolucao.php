<?php

namespace App\Models;

use App\Enums\StatusDevolucao;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devolucao extends Model
{

    protected $table = 'Devolucoes';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'DataRegistro',

        'Nome',

        'CPF',

        'Pedido',

        'Marketplace',

        'NotaFiscalEntrada',

        'NotaFiscalSaida',

        'Status',

        'Tipo',

        'Observacao',

        'Ativo',

        'NotaTransferencia',

        'DataRecebido',

        'DataConcluido',

        'QtdParcial',

        'QtdDevolvida',

        'QtdEnviada',

        'NotaFiscalTroca',

        'Quantidade',

        'CodigoEcommerce',

        'Motivo',

        'ScoreRisco',

        'NivelRisco',

        'FraudeConfirmada',

        'ProbabilidadeFraude',

        'AprovadaAutomaticamente',

    ];

    protected $casts = [

    'DataRegistro' => 'datetime',

    'DataRecebido' => 'datetime',

    'DataConcluido' => 'datetime',

    'Status' => StatusDevolucao::class,

    'Ativo' => 'boolean',

];

    public function itens(): HasMany
    {
        return $this->hasMany(
            ItemDevolucao::class,
            'DevolucaoId',
            'Id'
        );
    }

    public function arquivos(): HasMany
    {
        return $this->hasMany(
            ArquivoDevolucao::class,
            'DevolucaoId',
            'Id'
        );
    }

    public function historicos(): HasMany
{
    return $this->hasMany(
        Historico::class,
        'DevolucaoId',
        'Id'
    );
}

    protected function iniciais(): Attribute
    {
        return Attribute::make(
            get: function () {

                $partes = preg_split('/\s+/', trim($this->Nome));

                if (count($partes) === 1) {
                    return mb_substr($partes[0], 0, 2);
                }

                return
                    mb_substr($partes[0], 0, 1) .
                    mb_substr(end($partes), 0, 1);
            }
        );
    }

    protected function cpfFormatado(): Attribute
    {
        return Attribute::make(
            get: function () {

                $cpf = preg_replace('/\D/', '', (string) $this->CPF);

                if (strlen($cpf) !== 11) {
                    return $this->CPF;
                }

                return preg_replace(
                    "/(\d{3})(\d{3})(\d{3})(\d{2})/",
                    "$1.$2.$3-$4",
                    $cpf
                );
            }
        );
    }

    protected function dataRegistroFormatada(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->DataRegistro?->format('d/m/Y H:i')
        );
    }

protected function diasAbertos(): Attribute
{
    return Attribute::make(

        get: function () {

            if (!$this->DataRegistro) {
                return 0;
            }

            return $this->DataRegistro->startOfDay()
                ->diffInDays(now()->startOfDay());

        }

    );
}

    protected function slaCor(): Attribute
        {
            return Attribute::make(
                get: function () {

                    $dias = $this->dias_abertos;

                    return match (true) {

                        $dias <= 5 => 'verde',

                        $dias <= 10 => 'amarelo',

                        default => 'vermelho',

                    };
                }
            );
        }

protected function sla(): Attribute
{
    return Attribute::make(

        get: function () {

            if (!$this->DataRegistro) {
                return 'Hoje';
            }

            $dias = (int) $this->DataRegistro
                ->copy()
                ->startOfDay()
                ->diffInDays(now()->startOfDay());

            return match (true) {

                $dias === 0 => 'Hoje',

                $dias === 1 => '1 dia',

                default => "{$dias} dias",

            };

        }

    );
}

    protected function marketplaceCor(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->Marketplace?->cor() ?? 'secondary'
        );
    }

    protected function statusCor(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->Status) {

                StatusDevolucao::Pendente => 'warning',

                StatusDevolucao::Recebido => 'primary',

                StatusDevolucao::Concluido => 'success',

                default => 'secondary',

            }
        );
    }

    protected function statusDescricao(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->Status?->name ?? '-'
        );
    }

    protected function totalItens(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->relationLoaded('itens')
                ? $this->itens->count()
                : $this->itens()->count()
        );
    }

    protected function totalArquivos(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->relationLoaded('arquivos')
                ? $this->arquivos->count()
                : $this->arquivos()->count()
        );
    }

    protected function observacaoResumida(): Attribute
    {
        return Attribute::make(
            get: fn () => str($this->Observacao)
                ->limit(80)
                ->toString()
        );
    }
}
