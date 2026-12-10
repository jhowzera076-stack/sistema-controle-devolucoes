<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsuarioPermissao extends Model
{

    protected $table = 'UsuarioPermissoes';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'UsuarioId',

        'PermissaoId',

        'DataCadastro',

    ];

    protected $casts = [

        'DataCadastro' => 'datetime',

    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'UsuarioId',
            'Id'
        );
    }

    public function permissao(): BelongsTo
    {
        return $this->belongsTo(
            Permissao::class,
            'PermissaoId',
            'Id'
        );
    }
}
