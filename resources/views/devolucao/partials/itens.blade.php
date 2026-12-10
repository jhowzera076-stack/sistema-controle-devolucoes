    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white">

            <h5 class="mb-0">

                <i class="bi bi-box-seam me-2"></i>

                Itens da Devolução

            </h5>

        </div>

        <div class="card-body">

            <div id="areaDevolucao">

                <div class="form-check mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="parcialCheck">

                    <label
                        class="form-check-label">

                        Devolução Parcial

                    </label>

                </div>

                <div
                    id="parcialArea"
                    style="display:none;">

                    <div id="itensDevolucao"></div>

                    <button
                        type="button"
                        class="btn btn-outline-primary mt-3"
                        onclick="adicionarItem('Devolucao')">

                        <i class="bi bi-plus-circle"></i>

                        Adicionar Item

                    </button>

                </div>

            </div>

            <div
                id="areaTroca"
                style="display:none;">

                <hr>

                <h6>

                    Itens que serão recebidos

                </h6>

                <div id="itensReceber"></div>

                <button
                    type="button"
                    class="btn btn-outline-primary mt-2"
                    onclick="adicionarItem('Receber')">

                    <i class="bi bi-plus-circle"></i>

                    Adicionar Item

                </button>

                <div
                    id="areaEnviar"
                    class="mt-4">

                    <h6>

                        Itens que serão enviados

                    </h6>

                    <div id="itensEnviar"></div>

                    <button
                        type="button"
                        class="btn btn-outline-success mt-2"
                        onclick="adicionarItem('Enviar')">

                        <i class="bi bi-plus-circle"></i>

                        Adicionar Item

                    </button>

                </div>

            </div>

        </div>

    </div>

    <script>

    document.addEventListener("DOMContentLoaded",function(){

        let contador = 0;

        const tipo =
            document.getElementById("tipoSelect");

        const areaDevolucao =
            document.getElementById("areaDevolucao");

        const areaTroca =
            document.getElementById("areaTroca");

        const areaEnviar =
            document.getElementById("areaEnviar");

        const parcialCheck =
            document.getElementById("parcialCheck");

        const parcialArea =
            document.getElementById("parcialArea");

        function atualizarTela(){

            areaDevolucao.style.display="none";

            areaTroca.style.display="none";

            areaEnviar.style.display="none";

            if(tipo.value=="0"){

                areaDevolucao.style.display="block";

            }

            if(tipo.value=="1"){

                areaTroca.style.display="block";

                areaEnviar.style.display="block";

            }

            if(tipo.value=="2"){

                areaTroca.style.display="block";

            }

        }

        parcialCheck.addEventListener("change",()=>{

            parcialArea.style.display=

                parcialCheck.checked

                    ? "block"

                    : "none";

        });

        window.adicionarItem = function (

    tipoItem,

    descricao = '',

    quantidade = 1

){

    let destino = '';

    if(tipoItem === 'Devolucao'){

        destino = 'itensDevolucao';

    }

    if(tipoItem === 'Receber'){

        destino = 'itensReceber';

    }

    if(tipoItem === 'Enviar'){

        destino = 'itensEnviar';

    }

    let tipoValor = 0;

    if(tipoItem === 'Receber'){

        tipoValor = 1;

    }

    if(tipoItem === 'Enviar'){

        tipoValor = 2;

    }

    const html = `

    <div class="row g-2 mt-2 item-linha">

        <div class="col-md-6">

            <input

                name="Itens[${contador}][Descricao]"

                class="form-control"

                value="${descricao}"

                placeholder="Descrição do produto">

        </div>

        <div class="col-md-3">

            <input

                name="Itens[${contador}][Quantidade]"

                type="number"

                min="1"

                value="${quantidade}"

                class="form-control">

        </div>

        <div class="col-md-3">

            <input

                type="hidden"

                name="Itens[${contador}][Tipo]"

                value="${tipoValor}">

            <button

                type="button"

                class="btn btn-outline-danger w-100 remover-item">

                Remover

            </button>

        </div>

    </div>

    `;

    document

        .getElementById(destino)

        .insertAdjacentHTML(

            "beforeend",

            html

        );

    contador++;

}

        document.addEventListener("click",function(e){

            if(e.target.classList.contains("remover-item")){

                e.target.closest(".row").remove();

            }

        });

        tipo.addEventListener("change", atualizarTela);

atualizarTela();

const itensExistentes = @json(
    isset($devolucao)
        ? $devolucao->itens
        : []
);

if (itensExistentes.length > 0) {

    parcialCheck.checked = true;

    parcialArea.style.display = "block";

    itensExistentes.forEach(function(item){

        let tipoItem = "Devolucao";

        if(item.Tipo == 1){

            tipoItem = "Receber";

        }

        if(item.Tipo == 2){

            tipoItem = "Enviar";

        }

        adicionarItem(

            tipoItem,

            item.Descricao,

            item.Quantidade

        );

    });

}

});

    </script>
