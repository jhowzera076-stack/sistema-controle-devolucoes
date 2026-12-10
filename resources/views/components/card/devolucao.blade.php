@props([
    'devolucao'
])

<div class="card shadow-sm border-0 h-100">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-start">

            <div class="d-flex">

                <x-business.avatar
                    :nome="$devolucao->Nome"
                    size="52"
                />

                <div class="ms-3">

                    <h5 class="mb-1 fw-semibold">

                        {{ $devolucao->Nome }}

                    </h5>

                    <div class="text-muted small">

                        {{ $devolucao->cpf_formatado }}

                    </div>

                </div>

            </div>

            <x-badge.status
                :status="$devolucao->Status"
            />

        </div>

        <hr>

        <div class="row g-3">

            <div class="col-md-6">

                <small class="text-muted d-block">
                    Marketplace
                </small>

                <x-badge.marketplace
                    :marketplace="$devolucao->Marketplace"
                />

            </div>

            <div class="col-md-6">

                <small class="text-muted d-block">
                    Pedido
                </small>

                <strong>

                    {{ $devolucao->Pedido }}

                </strong>

            </div>

            <div class="col-md-6">

                <small class="text-muted d-block">
                    NF Entrada
                </small>

                {{ $devolucao->NotaFiscalEntrada ?? '-' }}

            </div>

            <div class="col-md-6">

                <small class="text-muted d-block">
                    NF Saída
                </small>

                {{ $devolucao->NotaFiscalSaida ?? '-' }}

            </div>

            <div class="col-md-6">

                <small class="text-muted d-block">
                    Data
                </small>

                {{ $devolucao->data_registro_formatada }}

            </div>

            <div class="col-md-6">

                <small class="text-muted d-block">
                    SLA
                </small>

                <span class="badge bg-{{ $devolucao->sla_cor }}">

                   Dias: {{ $devolucao->dias_abertos }}
<br>
SLA: {{ $devolucao->sla }}

                </span>

            </div>

            <div class="col-12">

                <small class="text-muted d-block">

                    Observação

                </small>

                {{ $devolucao->observacao_resumida }}

            </div>

        </div>

    </div>

    <div class="card-footer bg-white">

        <div class="d-flex justify-content-end gap-2">

            <a
                href="{{ route('devolucoes.show',$devolucao->Id) }}"
                class="btn btn-outline-primary btn-sm">

                <i class="bi bi-eye"></i>

            </a>

            <a
                href="{{ route('devolucoes.edit',$devolucao->Id) }}"
                class="btn btn-outline-secondary btn-sm">

                <i class="bi bi-pencil"></i>

            </a>

        </div>

    </div>

</div>
