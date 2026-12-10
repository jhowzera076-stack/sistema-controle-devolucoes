<?php

namespace App\Models;

use App\Enums\SetorUsuario;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Authenticatable
{

    protected $table = 'Usuarios';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'Nome',

        'Email',

        'SenhaHash',

        'Perfil',

        'Setor',

        'Ativo',

        'UltimoLogin',

        'DataCadastro',

    ];

    protected $hidden = [

        'SenhaHash',

    ];

    protected $casts = [

        'Ativo' => 'boolean',

        'UltimoLogin' => 'datetime',

        'DataCadastro' => 'datetime',

        'Setor' => SetorUsuario::class,

    ];

    public function getAuthPassword(): string
    {
        return $this->SenhaHash;
    }

    public function historicos(): HasMany
    {
        return $this->hasMany(
            Historico::class,
            'UsuarioId',
            'Id'
        );
    }

    public function permissoes(): BelongsToMany
{
    return $this->belongsToMany(

        Permissao::class,

        'UsuarioPermissoes',

        'UsuarioId',

        'PermissaoId',

        'Id',

        'Id'

    )->withPivot(
        'Id',
        'DataCadastro'
    );
}

    public function getSituacaoAttribute(): string
    {
        return $this->Ativo
            ? 'Ativo'
            : 'Inativo';
    }

    public function getPerfilDescricaoAttribute(): string
    {
        return $this->Perfil ?: '-';
    }

public function getSetorDescricaoAttribute(): string
{
    return $this->Setor?->descricao() ?? '-';
}

    public function possuiPermissao(string $nomePermissao): bool
{
    if ($this->Perfil === 'Administrador') {

        return true;

    }

    return $this->permissoes
        ->contains('Nome', $nomePermissao);
}

    public function possuiAlgumaPermissao(array $permissoes): bool
    {
        return $this->permissoes
            ->pluck('Nome')
            ->intersect($permissoes)
            ->isNotEmpty();
    }
}
