<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permissao extends Model
{

    protected $table = 'Permissoes';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'Nome',

        'Descricao',

        'Ativo',

        'DataCadastro',

    ];

    protected $casts = [

        'Ativo' => 'boolean',

        'DataCadastro' => 'datetime',

    ];

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(

            Usuario::class,

            'UsuarioPermissoes',

            'PermissaoId',

            'UsuarioId',

            'Id',

            'Id'

        )->withPivot(

            'DataCadastro'

        );
    }

    public function getSituacaoAttribute(): string
    {
        return $this->Ativo
            ? 'Ativa'
            : 'Inativa';
    }
}
