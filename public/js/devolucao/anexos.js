console.log('ANEXOS.JS CARREGADO');

document.addEventListener('DOMContentLoaded', () => {

    console.log('DOM CARREGADO');

    const modal = document.getElementById('modalAnexos');

    if (!modal) {
        console.error('Modal modalAnexos não encontrado.');
        return;
    }

    console.log('Modal encontrado.');

    const form = document.getElementById('formAnexos');

    if (!form) {
        console.error('Formulário formAnexos não encontrado.');
        return;
    }

    const lista = document.getElementById('listaAnexos');

    if (!lista) {
        console.error('Div listaAnexos não encontrada.');
        return;
    }

    const csrf = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    if (!csrf) {
        console.error('Meta CSRF não encontrada.');
        return;
    }

    let devolucaoId = null;

    modal.addEventListener('show.bs.modal', async function (event) {

        console.log('Evento show.bs.modal disparado.');

        const botao = event.relatedTarget;

        console.log('Botão:', botao);

        if (!botao) {
            console.error('event.relatedTarget veio nulo.');
            return;
        }

        devolucaoId = botao.dataset.devolucaoId;

        console.log('Devolução:', devolucaoId);

        form.action = `/devolucoes/${devolucaoId}/anexos`;

        await carregarLista();

    });

    form.addEventListener('submit', async function (e) {

        console.log('SUBMIT INTERCEPTADO');

        e.preventDefault();

        const dados = new FormData(form);

        try {

            const response = await fetch(form.action, {

                method: 'POST',

                headers: {

                    'X-CSRF-TOKEN': csrf,

                    'X-Requested-With': 'XMLHttpRequest'

                },

                body: dados

            });

            console.log('Status upload:', response.status);

            const json = await response.json();

            console.log(json);

            if (!json.success) {

                alert(json.message ?? 'Erro ao enviar.');

                return;

            }

            form.reset();

            await carregarLista();

        }

        catch (erro) {

            console.error(erro);

        }

    });

    document.addEventListener('click', async function (e) {

        const botao = e.target.closest('.btnExcluirAnexo');

        if (!botao) {
            return;
        }

        e.preventDefault();

        console.log('Excluir:', botao.dataset.id);

        if (!confirm('Deseja excluir este anexo?')) {
            return;
        }

        try {

            const response = await fetch(

                `/anexos/${botao.dataset.id}`,

                {

                    method: 'DELETE',

                    headers: {

                        'X-CSRF-TOKEN': csrf,

                        'X-Requested-With': 'XMLHttpRequest'

                    }

                }

            );

            console.log('Status exclusão:', response.status);

            const json = await response.json();

            console.log(json);

            if (json.success) {

                await carregarLista();

            }

        }

        catch (erro) {

            console.error(erro);

        }

    });

    async function carregarLista() {

        console.log('Carregando anexos...');

        lista.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border spinner-border-sm"></div>
                <div class="mt-2">
                    Carregando...
                </div>
            </div>
        `;

        try {

            const response = await fetch(

                `/devolucoes/${devolucaoId}/anexos`,

                {

                    headers: {

                        'X-Requested-With': 'XMLHttpRequest'

                    }

                }

            );

            console.log('Status lista:', response.status);

            lista.innerHTML = await response.text();

        }

        catch (erro) {

            console.error(erro);

        }

    }

});
