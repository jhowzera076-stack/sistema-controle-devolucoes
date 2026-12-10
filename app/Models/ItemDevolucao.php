<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemDevolucao extends Model
{
    /**
     * Nome da tabela.
     */
    protected $table = 'ItensDevolucao';

    /**
     * Chave primária.
     */
    protected $primaryKey = 'Id';

    /**
     * A tabela não possui created_at e updated_at.
     */
    public $timestamps = false;

    /**
     * Campos permitidos para inserção.
     */
    protected $fillable = [

        'DevolucaoId',

        'Descricao',

        'Quantidade',

        'Tipo'

    ];

    public function devolucao()
    {
        return $this->belongsTo(
            Devolucao::class,
            'DevolucaoId',
            'Id'
        );
    }
}
