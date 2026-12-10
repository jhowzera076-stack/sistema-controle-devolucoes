<?php

namespace App\Enums\Historico;

enum AcaoHistorico: string
{

    case Cadastro = 'Cadastro';

    case Alteracao = 'Alteração';

    case Exclusao = 'Exclusão';

    case Visualizacao = 'Visualização';

    case Login = 'Login';

    case Logout = 'Logout';

    case Recebimento = 'Recebimento';

    case Conclusao = 'Conclusão';

    case Cancelamento = 'Cancelamento';

    case Upload = 'Upload';

    case Download = 'Download';

    case AlteracaoPermissao = 'Alteração de Permissão';

    case Exportacao = 'Exportação';

    case Importacao = 'Importação';

    case Erro = 'Erro';

    case ProcessoAutomatico = 'Processo Automático';
}
