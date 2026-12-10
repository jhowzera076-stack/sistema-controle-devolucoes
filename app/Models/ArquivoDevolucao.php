<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArquivoDevolucao extends Model
{

    protected $table = 'ArquivosDevolucao';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'DevolucaoId',

        'NomeArquivo',

        'NomeOriginal',

        'CaminhoArquivo',

        'TipoArquivo',

        'TamanhoArquivo',

        'UsuarioId',

        'DataUpload',

    ];

    protected $casts = [

        'DataUpload' => 'datetime',

        'TamanhoArquivo' => 'integer',

        'UsuarioId' => 'integer',

    ];

    public function devolucao(): BelongsTo
    {
        return $this->belongsTo(
            Devolucao::class,
            'DevolucaoId',
            'Id'
        );
    }
}
