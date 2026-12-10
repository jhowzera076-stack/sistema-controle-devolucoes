<?php

namespace App\Models;

use App\Enums\StatusDevolucao;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historico extends Model
{

    protected $table = 'Historicos';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'DevolucaoId',

        'Modulo',

        'Acao',

        'Evento',

        'Registro',

        'Status',

        'Observacao',

        'UsuarioId',

        'NomeUsuario',

        'DataRegistro',

        'IP',

        'Navegador',

    ];

    protected $casts = [

        'DevolucaoId' => 'integer',

        'UsuarioId' => 'integer',

        'Status' => StatusDevolucao::class,

        'DataRegistro' => 'datetime',

    ];

    public function devolucao(): BelongsTo
    {
        return $this->belongsTo(
            Devolucao::class,
            'DevolucaoId',
            'Id'
        );
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'UsuarioId',
            'Id'
        );
    }

    public function getDataFormatadaAttribute(): string
    {
        return $this->DataRegistro?->format('d/m/Y H:i') ?? '-';
    }

    public function getStatusCorAttribute(): string
    {
        return match ($this->Status) {

            StatusDevolucao::Pendente => 'warning',

            StatusDevolucao::Recebido => 'primary',

            StatusDevolucao::Concluido => 'success',

            default => 'secondary',

        };
    }

    public function getStatusDescricaoAttribute(): string
    {
        return $this->Status?->descricao() ?? '-';
    }
}
