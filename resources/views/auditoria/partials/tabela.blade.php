<div class="card shadow-sm border-0 rounded-4 overflow-hidden">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0 auditoria-table">

            <thead class="table-light">

                <tr>

                    <th style="width:140px">
                        Data/Hora
                    </th>

                    <th class="text-center" style="width:120px">
                        Módulo
                    </th>

                    <th class="text-center" style="width:120px">
                        Ação
                    </th>

                    <th>
                        Evento
                    </th>

                    <th style="width:150px">
                        Registro
                    </th>

                    <th style="width:250px">
                        Usuário
                    </th>

                    <th class="text-center" style="width:90px">
                        Detalhes
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($auditorias as $auditoria)

                    <tr>

                        {{-- Data --}}
                        <td>

                            <div class="fw-semibold text-dark">

                                <i class="bi bi-calendar-event text-primary me-1"></i>

                                {{ $auditoria->DataRegistro?->format('d/m/Y') }}

                            </div>

                            <small class="text-muted">

                                {{ $auditoria->DataRegistro?->format('H:i:s') }}

                            </small>

                        </td>

                        {{-- Módulo --}}
                        <td class="text-center">

                            <x-badge-modulo :modulo="$auditoria->Modulo" />

                        </td>

                        {{-- Ação --}}
                        <td class="text-center">

                            <x-badge-acao :acao="$auditoria->Acao" />

                        </td>

                        {{-- Evento --}}
                        <td>

                            <span class="auditoria-evento">

                                {{ $auditoria->Evento }}

                            </span>

                        </td>

                        {{-- Registro --}}
                        <td>

                            <span class="auditoria-registro">

                                {{ strtoupper($auditoria->Registro ?? '-') }}

                            </span>

                        </td>

                        {{-- Usuário --}}
                        <td>

                            <div class="d-flex align-items-center">

                                <div class="auditoria-avatar">

                                    {{ strtoupper(substr($auditoria->NomeUsuario ?? '?', 0, 2)) }}

                                </div>

                                <div>

                                    <div class="fw-semibold">

                                        {{ $auditoria->NomeUsuario ?? '-' }}

                                    </div>

                                    <small class="text-muted">

                                        ID: {{ $auditoria->UsuarioId ?? '-' }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        {{-- Detalhes --}}
                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-auditoria"
                                data-bs-toggle="modal"
                                data-bs-target="#modalAuditoria{{ $auditoria->Id }}"
                                title="Visualizar detalhes">

                                <i class="bi bi-eye"></i>

                            </button>

                        </td>

                    </tr>

                    @include('auditoria.partials.modal')

                @empty

                    <tr>

                        <td
                            colspan="7"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-clock-history display-5 d-block mb-3"></i>

                            <h6 class="mb-2">

                                Nenhum registro encontrado

                            </h6>

                            <small>

                                Não existem eventos de auditoria para os filtros informados.

                            </small>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if($auditorias->hasPages())

        <div class="card-footer auditoria-footer">

            {{ $auditorias->links('pagination::bootstrap-5') }}

        </div>

    @endif

</div>
