@props([
    'devolucao'
])

<div class="devolucao-card-header">

    <div class="d-flex align-items-center">

        <x-business.avatar
            :nome="$devolucao->Nome"
            size="58"
        />

        <div class="ms-3">

            <h5 class="mb-1 fw-bold">

                {{ $devolucao->Nome }}

            </h5>

            <div class="text-muted small">

                {{ $devolucao->cpf_formatado }}

            </div>

            <div class="mt-2 d-flex flex-wrap gap-2">

                <x-badge.marketplace
                    :marketplace="$devolucao->Marketplace"
                />

                <x-badge.status
                    :status="$devolucao->Status"
                />

            </div>

        </div>

    </div>

    <div class="text-end">

        <small class="text-muted d-block">

            Pedido

        </small>

        <div class="fw-semibold">

            {{ $devolucao->Pedido ?: '-' }}

        </div>

        @if(!empty($devolucao->CodigoEcommerce))

            <small
                class="text-muted d-block mt-2">

                Código E-commerce

            </small>

            <div>

                {{ $devolucao->CodigoEcommerce }}

            </div>

        @endif

    </div>

</div>
