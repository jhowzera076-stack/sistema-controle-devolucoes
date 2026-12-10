<?php

namespace App\Enums\Historico;

enum ModuloHistorico: string
{
    case Devolucoes = 'Devoluções';

    case Usuarios = 'Usuários';

    case Permissoes = 'Permissões';

    case Auditoria = 'Auditoria';

    case Dashboard = 'Dashboard';

    case Sistema = 'Sistema';
}
