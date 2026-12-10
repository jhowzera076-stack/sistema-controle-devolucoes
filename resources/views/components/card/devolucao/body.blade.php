@props([
    'devolucao'
])

<div class="devolucao-card-body">

    <div class="row g-4">

        <div class="col-md-6">

            <x-info-item
                titulo="Nota Fiscal Entrada"
                :valor="$devolucao->NotaFiscalEntrada ?: '-'"
                icone="bi-box-arrow-in-down"
            />

        </div>

        <div class="col-md-6">

            <x-info-item
                titulo="Nota Fiscal Saída"
                :valor="$devolucao->NotaFiscalSaida ?: '-'"
                icone="bi-box-arrow-up"
            />

        </div>

        <div class="col-md-6">

            <x-info-item
                titulo="Quantidade"
                :valor="$devolucao->Quantidade ?: '-'"
                icone="bi-123"
            />

        </div>

        <div class="col-md-6">

            <x-info-item
                titulo="Tipo"
                :valor="$devolucao->Tipo ?: '-'"
                icone="bi-tag"
            />

        </div>

        <div class="col-md-6">

            <x-info-item
                titulo="Data do Registro"
                :valor="$devolucao->data_registro_formatada"
                icone="bi-calendar-event"
            />

        </div>

        <div class="col-md-6">

            <x-info-item
                titulo="Motivo"
                :valor="$devolucao->Motivo ?: '-'"
                icone="bi-chat-left-text"
            />

        </div>

        <div class="col-12">

            <label class="devolucao-label">

                Observação

            </label>

            <div class="devolucao-info mt-1">

                {{ $devolucao->observacao_resumida ?: '-' }}

            </div>

        </div>

    </div>

</div>
