console.log('VISUALIZAR.JS CARREGADO');

document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('modalVisualizar');

    if (!modal) {
        return;
    }

    const conteudo = document.getElementById('conteudoVisualizacao');

    modal.addEventListener('show.bs.modal', async function (event) {

        const botao = event.relatedTarget;

        if (!botao) {
            return;
        }

        const devolucaoId = botao.dataset.devolucaoId;

        conteudo.innerHTML = `

            <div class="text-center py-5">

                <div class="spinner-border text-primary"></div>

                <div class="mt-3">

                    Carregando informações...

                </div>

            </div>

        `;

        try {

            const response = await fetch(

                `/devolucoes/${devolucaoId}/visualizar`,

                {

                    headers: {

                        'X-Requested-With': 'XMLHttpRequest'

                    }

                }

            );

            const html = await response.text();

console.log(html);

conteudo.innerHTML = html;

        }

        catch (erro) {

            console.error(erro);

            conteudo.innerHTML = `

                <div class="alert alert-danger">

                    Não foi possível carregar a devolução.

                </div>

            `;

        }

    });

});
