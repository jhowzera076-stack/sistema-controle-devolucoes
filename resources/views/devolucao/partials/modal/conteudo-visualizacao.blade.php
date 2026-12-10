<div class="container-fluid">

<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <div class="d-flex align-items-center">

                    <x-business.avatar
                        :name="$devolucao->Nome"
                        size="65" />

                    <div class="ms-3">

                        <h3 class="fw-bold mb-1">

                            {{ ucwords(strtolower($devolucao->Nome)) }}

                        </h3>

                        <div class="text-muted mb-3">

                            CPF: {{ $devolucao->cpf_formatado }}

                        </div>

                        <div class="d-flex flex-wrap gap-3">

                            <div>

                                <i class="bi bi-bag me-1 text-primary"></i>

                                <strong>Pedido:</strong>

                                {{ $devolucao->Pedido }}

                            </div>

                            <div>

                                <i class="bi bi-shop me-1 text-primary"></i>

                                {{ $devolucao->Marketplace }}

                            </div>

                            <div>

                                <i class="bi bi-calendar-event me-1 text-primary"></i>

                                {{ $devolucao->DataRegistro?->format('d/m/Y H:i') }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <span class="badge rounded-pill fs-6 px-4 py-3 text-bg-{{ $devolucao->Status->cor() }}">

                    {{ $devolucao->Status->descricao() }}

                </span>

            </div>

        </div>

    </div>

</div>

    <div class="card-body">

    <div class="row g-3">

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-shop me-1"></i>

                    Marketplace

                </small>

                <x-badge.marketplace
                    :marketplace="$devolucao->Marketplace"/>

            </div>

        </div>

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-bag me-1"></i>

                    Pedido

                </small>

                <strong class="fs-5">

                    {{ $devolucao->Pedido }}

                </strong>

            </div>

        </div>

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-calendar-event me-1"></i>

                    Data

                </small>

                {{ $devolucao->DataRegistro?->format('d/m/Y H:i') }}

            </div>

        </div>

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-receipt me-1"></i>

                    NF Entrada

                </small>

                <strong>

                    {{ $devolucao->NotaFiscalEntrada ?: '-' }}

                </strong>

            </div>

        </div>

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-box-arrow-right me-1"></i>

                    NF Saída

                </small>

                <strong>

                    {{ $devolucao->NotaFiscalSaida ?: '-' }}

                </strong>

            </div>

        </div>

        <div class="col-md-4">

            <div class="border rounded-3 p-3 h-100">

                <small class="text-muted d-block mb-2">

                    <i class="bi bi-truck me-1"></i>

                    Nota Transferência

                </small>

                <strong>

                    {{ $devolucao->NotaTransferencia ?: '-' }}

                </strong>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-light d-flex align-items-center">

        <i class="bi bi-chat-left-text me-2 text-primary"></i>

        <strong>

            Observação

        </strong>

    </div>

    <div class="card-body">

        @if(filled($devolucao->Observacao))

            <div class="border rounded-3 bg-light p-3">

                {!! nl2br(e($devolucao->Observacao)) !!}

            </div>

        @else

            <div class="text-center py-4">

                <i class="bi bi-chat-square-text display-6 text-secondary d-block mb-3"></i>

                <p class="text-muted mb-0">

                    Nenhuma observação cadastrada para esta devolução.

                </p>

            </div>

        @endif

    </div>

</div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-light">

            <strong>

                <i class="bi bi-box-seam me-2"></i>

                Itens da Devolução

            </strong>

        </div>

        <div class="card-body p-0">

    @if($devolucao->itens->isNotEmpty())

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Descrição</th>

                        <th class="text-center" width="120">

                            Quantidade

                        </th>

                        <th class="text-center" width="150">

                            Tipo

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($devolucao->itens as $item)

                        <tr>

                            <td>

                                <strong>

                                    {{ $item->Descricao }}

                                </strong>

                            </td>

                            <td class="text-center">

                                <span class="badge bg-primary">

                                    {{ $item->Quantidade }}

                                </span>

                            </td>

                            <td class="text-center">

                                @switch($item->Tipo)

                                    @case(0)

                                        <span class="badge bg-danger">

                                            Devolução

                                        </span>

                                        @break

                                    @case(1)

                                        <span class="badge bg-success">

                                            Receber

                                        </span>

                                        @break

                                    @case(2)

                                        <span class="badge bg-warning text-dark">

                                            Enviar

                                        </span>

                                        @break

                                    @default

                                        <span class="badge bg-secondary">

                                            -

                                        </span>

                                @endswitch

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="p-4 text-center text-muted">

            <i class="bi bi-box-seam display-6 d-block mb-3"></i>

            Nenhum item informado.

        </div>

    @endif

</div>

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-light">

            <strong>

                <i class="bi bi-paperclip me-2"></i>

                Anexos

            </strong>

        </div>

        <div class="card-body">

            <button
                type="button"
                class="btn btn-primary"
                data-bs-dismiss="modal"
                data-bs-toggle="modal"
                data-bs-target="#modalAnexos"
                data-devolucao-id="{{ $devolucao->Id }}">

                <i class="bi bi-paperclip me-2"></i>

                Gerenciar Anexos

            </button>

        </div>

    </div>

<div class="card shadow-sm border-0">

    <div class="card-header bg-light d-flex align-items-center">

        <i class="bi bi-clock-history text-primary me-2"></i>

        <strong>

            Histórico da Devolução

        </strong>

    </div>

    <div class="card-body">

        @if($devolucao->historicos->isNotEmpty())

            <div class="timeline">

                @foreach($devolucao->historicos as $historico)

                    <div class="timeline-item">

                        <div class="timeline-marker">

                            <i class="bi bi-check-lg"></i>

                        </div>

                        <div class="timeline-content">

                            <div class="d-flex justify-content-between align-items-center mb-2">

                                <h6 class="mb-0 fw-semibold">

                                    {{ $historico->Evento }}

                                </h6>

                                <span class="badge bg-light text-dark border">

                                    <i class="bi bi-calendar-event me-1"></i>

                                    {{ $historico->DataRegistro?->format('d/m/Y H:i') }}

                                </span>

                            </div>

                            @if(!empty($historico->Observacao))

                                <div class="border-start border-3 border-primary ps-3 text-muted">

                                    {!! nl2br(e($historico->Observacao)) !!}

                                </div>

                            @else

                                <div class="text-muted fst-italic">

                                    Nenhuma observação registrada.

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="text-center py-5">

                <i class="bi bi-clock-history display-5 text-secondary d-block mb-3"></i>

                <h6 class="text-muted mb-2">

                    Nenhum histórico encontrado

                </h6>

                <p class="text-muted mb-0">

                    Esta devolução ainda não possui eventos registrados.

                </p>

            </div>

        @endif

    </div>

</div>
