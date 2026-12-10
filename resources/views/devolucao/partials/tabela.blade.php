<div class="card shadow-sm border-0 mt-3" id="listaDevolucoes">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>Data</th>

                    <th>Cliente</th>

                    <th>Marketplace</th>

                    <th>CPF</th>

                    <th>Pedido</th>

                    <th>NF Entrada</th>

                    <th>Status</th>

                    <th>Motivo</th>

                    <th>Obs</th>

                    <th>N.T</th>

                    <th>Gerenciar</th>

                </tr>

            </thead>

            <tbody>

                @forelse($devolucoes as $item)
                    @php

                        $diasAberto = $item->dias_abertos;

                        $linhaAtrasada = $diasAberto > 5 && $item->Status !== \App\Enums\StatusDevolucao::Concluido;

                    @endphp

                    <tr class="{{ $linhaAtrasada ? 'linha-atrasada' : '' }}">

                        {{-- DATA --}}
<td style="width:110px;">

    <div class="data-box">

        <div class="data-linha">

            <i class="bi bi-calendar-event"></i>

            <span>

                {{ $item->DataRegistro?->format('d/m/Y') }}

            </span>

        </div>

        <div class="data-linha">

            <i class="bi bi-clock"></i>

            <span>

                {{ $item->DataRegistro?->format('H:i') }}

            </span>

        </div>

    </div>

</td>

                        <td>

                            <div class="d-flex align-items-center gap-3">

                                {{-- Avatar --}}
                                <div class="avatar-circle">

                                    @php

                                        $iniciais = collect(explode(' ', trim($item->Nome)))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($p) => mb_substr($p, 0, 1))
                                            ->join('');

                                    @endphp

                                    {{ mb_strtoupper($iniciais) }}

                                </div>

                                {{-- Cliente --}}
                                <div>

                                    <strong class="text-uppercase">

                                        {{ $item->Nome }}

                                    </strong>

                                    @php

                                        $temItens = isset($item->itens) && $item->itens->count() > 0;

                                    @endphp

                                    <div class="mt-1">

                                        @if ($temItens)
                                            <span class="tag tag-parcial">

                                                PARCIAL

                                            </span>
                                        @else
                                            <span class="tag tag-devolucao">

                                                DEVOLUÇÃO

                                            </span>
                                        @endif

                                    </div>

                                </div>

                            </div>

                        </td>

<td>

    @php

        $marketplace = trim($item->Marketplace ?? '-');

        $inicial = mb_strtoupper(mb_substr($marketplace, 0, 1));

    @endphp

    <div class="marketplace-box">

        <div class="marketplace-icon">

            {{ $inicial }}

        </div>

        <span class="marketplace-nome">

            {{ mb_strtoupper($marketplace) }}

        </span>

    </div>

</td>

{{-- CPF --}}
<td>

    {{ $item->cpf_formatado }}

</td>

<td class="pedido-coluna">

    @if(!empty($item->Pedido))

        <div class="pedido-item">

            <i class="bi bi-cart3"></i>

            <span>{{ strtoupper($item->Pedido) }}</span>

        </div>

    @else

        <span class="text-muted">-</span>

    @endif

</td>

<td class="nf-coluna">

    @if(!empty($item->NotaFiscalEntrada))

        <div class="nf-item">

            <i class="bi bi-receipt"></i>

            <strong>

                {{ $item->NotaFiscalEntrada }}

            </strong>

        </div>

    @else

        <span class="text-muted">-</span>

    @endif

</td>

<td>

    @php

        switch ($item->Status) {

            case \App\Enums\StatusDevolucao::Concluido:
                $classe = 'status-concluido';
                $icone = 'bi-check-circle-fill';
                break;

            case \App\Enums\StatusDevolucao::Recebido:
                $classe = 'status-recebido';
                $icone = 'bi-box-seam-fill';
                break;

            default:
                $classe = 'status-pendente';
                $icone = 'bi-clock-fill';
                break;

        }

    @endphp

    <span class="status-badge {{ $classe }}">

        <i class="bi {{ $icone }}"></i>

        {{ $item->Status->descricao() }}

    </span>

</td>

{{--
<td class="sla-coluna">

    <span class="sla-badge sla-{{ $item->sla_cor }}">

        <i class="bi bi-clock-history"></i>

        {{ $item->sla }}

    </span>

</td>
--}}

{{-- MOTIVO --}}

<td>

    <span class="fw-medium">

        {{ $item->Motivo ?: '-' }}

    </span>

</td>

{{-- OBS --}}

<td class="text-center">

    <button type="button" class="btn btn-sm btn-outline-primary btnVisualizar" data-bs-toggle="modal"
        data-bs-target="#modalVisualizar" data-devolucao-id="{{ $item->Id }}" title="Visualizar devolução">

        <i class="bi bi-eye"></i>

    </button>

</td>

{{-- NT --}}
<td>

    @if(!empty($item->NotaTransferencia))

        <span class="nt-badge">

            <strong>NT:</strong>

            {{ $item->NotaTransferencia }}

        </span>

    @else

        <span class="text-muted">-</span>

    @endif

</td>

{{-- GERENCIAR --}}
<td class="text-center" onclick="event.stopPropagation();">

    <div class="dropdown">

        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">

            <i class="bi bi-three-dots-vertical"></i>

        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow">

            @if ($item->Status === \App\Enums\StatusDevolucao::Pendente)
                <li>

                    <form action="{{ route('devolucoes.receber', $item->Id) }}" method="POST">

                        @csrf

                        <button type="submit" class="dropdown-item"
                            onclick="return confirm('Confirma o recebimento desta devolução?');">

                            <i class="bi bi-box-seam me-2 text-success"></i>

                            Receber

                        </button>

                    </form>

                </li>
            @endif

            <li>

                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalAnexos"
                    data-devolucao-id="{{ $item->Id }}">

                    <i class="bi bi-paperclip me-2"></i>

                    Anexos

                </button>

            </li>

            <li>

                <a href="{{ route('devolucoes.edit', $item->Id) }}" class="dropdown-item">

                    <i class="bi bi-pencil-square me-2"></i>

                    Editar

                </a>

            </li>

            <li>
                <hr class="dropdown-divider">
            </li>

            <li>

                <form action="{{ route('devolucoes.destroy', $item->Id) }}" method="POST"
                    onsubmit="return confirm('Deseja realmente excluir esta devolução?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="dropdown-item text-danger">

                        <i class="bi bi-trash me-2"></i>

                        Excluir

                    </button>

                </form>

            </li>

        </ul>

    </div>

</td>

</tr>

@empty

<tr>

    <td colspan="11">

        <div class="sem-registros">

            <div class="sem-registros-icon">

                <i class="bi bi-box-seam"></i>

            </div>

            <h3>

                Nenhuma devolução encontrada

            </h3>

            <p>

                Não existem registros para os filtros informados.

            </p>

        </div>

    </td>

</tr>
@endforelse

</tbody>

</table>

</div>

<div class="card-footer bg-white">

    {{ $devolucoes->links() }}

</div>

</div>
