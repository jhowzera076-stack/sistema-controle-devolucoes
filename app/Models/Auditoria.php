<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auditoria extends Model
{

    protected $table = 'Auditorias';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [

        'Modulo',

        'Acao',

        'Evento',

        'Registro',

        'Observacao',

        'UsuarioId',

        'NomeUsuario',

        'IP',

        'Navegador',

        'DataRegistro',

    ];

    protected $casts = [

        'DataRegistro' => 'datetime',

    ];
}
