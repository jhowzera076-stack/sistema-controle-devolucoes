@props([
    'devolucao'
])

<x-ui.card class="mb-3">

    <div class="d-flex justify-content-between align-items-start">

        <div class="d-flex align-items-center">

            <x-business.avatar
                :name="$devolucao->Nome"/>

            <div class="ms-3">

                <h5 class="mb-1">

                    {{ $devolucao->Nome }}

                </h5>

                <small class="text-muted">

                    Pedido: {{ $devolucao->Pedido }}

                </small>

            </div>

        </div>

        <div class="text-end">

            <x-business.status-badge
                :status="$devolucao->Status"/>

            <br>

            <small class="text-muted">

                {{ optional($devolucao->DataRegistro)->format('d/m/Y') }}

            </small>

        </div>

    </div>

    <hr>

    <div class="row">

        <div class="col-md-4">

            <strong>CPF</strong>

            <br>

            {{ $devolucao->CPF }}

        </div>

        <div class="col-md-4">

            <strong>Marketplace</strong>

            <br>

            <x-business.marketplace-badge
                :marketplace="$devolucao->Marketplace"/>

        </div>

        <div class="col-md-4">

            <strong>NF Entrada</strong>

            <br>

            {{ $devolucao->NotaFiscalEntrada }}

        </div>

    </div>

    @if($devolucao->Observacao)

        <hr>

        <small class="text-muted">

            {{ $devolucao->Observacao }}

        </small>

    @endif

    <x-slot:footer>

        <div class="d-flex justify-content-end gap-2">

            {{ $slot }}

        </div>

    </x-slot:footer>

</x-ui.card>
