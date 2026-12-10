<?php

namespace App\Enums;

enum StatusDevolucao: int
{
    /**
     * A devolução foi criada, mas ainda não foi recebida.
     */
    case Pendente = 0;

    /**
     * A devolução foi recebida pela empresa.
     */
    case Recebido = 1;

    /**
     * Processo concluído.
     */
    case Concluido = 2;

    /**
     * Retorna o texto amigável do status.
     */
    public function descricao(): string
    {
        return match ($this) {

            self::Pendente => 'Pendente',

            self::Recebido => 'Recebido',

            self::Concluido => 'Concluído',

        };
    }

    /**
     * Retorna a classe Bootstrap utilizada na badge.
     */
    public function cor(): string
    {
        return match ($this) {

            self::Pendente => 'warning',

            self::Recebido => 'info',

            self::Concluido => 'success',

        };
    }
}
