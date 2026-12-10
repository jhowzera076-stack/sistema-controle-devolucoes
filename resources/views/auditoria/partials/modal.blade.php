<div
    class="modal fade"
    id="modalAuditoria{{ $auditoria->Id }}"
    tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow">

            {{-- Cabeçalho --}}
            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">

                    <i class="bi bi-clock-history me-2"></i>

                    Detalhes da Auditoria

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>

            {{-- Corpo --}}
            <div class="modal-body">

                <div class="row g-4">

                    {{-- Data --}}
                    <div class="col-md-6">

                        <label class="form-label fw-bold text-muted">

                            Data/Hora

                        </label>

                        <div>

                            {{ $auditoria->DataRegistro?->format('d/m/Y H:i:s') }}

                        </div>

                    </div>

                    {{-- Usuário --}}
                    <div class="col-md-6">

                        <label class="form-label fw-bold text-muted">

                            Usuário

                        </label>

                        <div>

                            {{ $auditoria->NomeUsuario }}

                        </div>

                    </div>

                    {{-- Módulo --}}
                    <div class="col-md-6">

                        <label class="form-label fw-bold text-muted">

                            Módulo

                        </label>

                        <div>

                            <span class="badge bg-primary">

                                {{ $auditoria->Modulo }}

                            </span>

                        </div>

                    </div>

                    {{-- Ação --}}
                    <div class="col-md-6">

                        <label class="form-label fw-bold text-muted">

                            Ação

                        </label>

                        <div>

                            <span class="badge bg-success">

                                {{ $auditoria->Acao }}

                            </span>

                        </div>

                    </div>

                    {{-- Evento --}}
                    <div class="col-12">

                        <label class="form-label fw-bold text-muted">

                            Evento

                        </label>

                        <div>

                            {{ $auditoria->Evento }}

                        </div>

                    </div>

                    {{-- Registro --}}
                    <div class="col-12">

                        <label class="form-label fw-bold text-muted">

                            Registro

                        </label>

                        <div>

                            {{ $auditoria->Registro ?? '-' }}

                        </div>

                    </div>

                    {{-- Observação --}}
                    <div class="col-12">

                        <label class="form-label fw-bold text-muted">

                            Observação

                        </label>

                        <div class="border rounded p-3 bg-light">

                            {{ $auditoria->Observacao ?? 'Nenhuma observação.' }}

                        </div>

                    </div>

                    {{-- IP --}}
                    <div class="col-md-4">

                        <label class="form-label fw-bold text-muted">

                            Endereço IP

                        </label>

                        <div>

                            <code>

                                {{ $auditoria->IP }}

                            </code>

                        </div>

                    </div>

                    {{-- Navegador --}}
                    <div class="col-md-8">

                        <label class="form-label fw-bold text-muted">

                            Navegador

                        </label>

                        <div class="small">

                            {{ $auditoria->Navegador }}

                        </div>

                    </div>

                </div>

            </div>

            {{-- Rodapé --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    <i class="bi bi-x-circle me-2"></i>

                    Fechar

                </button>

            </div>

        </div>

    </div>

</div>
