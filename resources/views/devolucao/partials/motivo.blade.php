<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            <i class="bi bi-exclamation-circle me-2"></i>

            Motivo da Devolução

        </h5>

    </div>

    <div class="card-body">

        <p class="text-muted mb-4">

            Selecione o motivo da devolução.

        </p>

        <input
            type="hidden"
            name="Motivo"
            id="motivoSelecionado"
            value="{{ old('Motivo', $devolucao->Motivo ?? '') }}">

        <div class="row g-3">

            @php

                $motivos = [

                    'Produto com defeito',

                    'Produto incorreto',

                    'Tamanho incorreto',

                    'Cor incorreta',

                    'Arrependimento',

                    'Atraso na entrega',

                    'Embalagem avariada',

                    'Outro'

                ];

            @endphp

            @foreach($motivos as $motivo)

                <div class="col-lg-3 col-md-4 col-sm-6">

                    <div
                        class="card motivo-card h-100 text-center p-3"

                        data-value="{{ $motivo }}">

                        <strong>

                            {{ $motivo }}

                        </strong>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

<style>

.motivo-card{

    cursor:pointer;

    transition:.20s;

    border:2px solid transparent;

}

.motivo-card:hover{

    transform:translateY(-4px);

    border-color:#0d6efd;

}

.motivo-card.selected{

    border-color:#0d6efd;

    background:#eaf3ff;

}

</style>

<script>

document.addEventListener("DOMContentLoaded",function(){

    const cards =
        document.querySelectorAll(".motivo-card");

    const input =
        document.getElementById("motivoSelecionado");

    cards.forEach(card=>{

        if(card.dataset.value===input.value){

            card.classList.add("selected");

        }

        card.addEventListener("click",function(){

            cards.forEach(c=>c.classList.remove("selected"));

            card.classList.add("selected");

            input.value=card.dataset.value;

        });

    });

});

</script>
