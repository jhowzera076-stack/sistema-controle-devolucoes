<div class="col-xl-8">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-white border-0">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-clock-history text-primary me-2"></i>

                        Últimas Atividades

                    </h5>

                    <small class="text-muted">

                        Auditoria das últimas ações realizadas no sistema

                    </small>

                </div>

                <a
                    href="{{ route('auditoria.index') }}"
                    class="btn btn-outline-primary btn-sm">

                    <i class="bi bi-box-arrow-up-right me-1"></i>

                    Ver Auditoria

                </a>

            </div>

        </div>

        <div class="card-body">

            @forelse($atividades as $atividade)

                <div class="dashboard-timeline-item">

                    {{-- Avatar --}}
                    <div class="dashboard-avatar">

                        {{ strtoupper(substr($atividade->NomeUsuario ?? '?',0,1)) }}

                    </div>

                    {{-- Conteúdo --}}
                    <div class="dashboard-timeline-content">

                        <div class="d-flex justify-content-between align-items-start flex-wrap">

                            <div>

                                <div class="fw-bold">

                                    {{ $atividade->NomeUsuario }}

                                </div>

                                <div class="mt-2">

                                    <x-badge-modulo
                                        :modulo="$atividade->Modulo" />

                                    <x-badge-acao
                                        :acao="$atividade->Acao" />

                                </div>

                            </div>

                            <small class="text-muted">

                                {{ $atividade->DataRegistro?->format('d/m/Y H:i') }}

                            </small>

                        </div>

                        @if(!empty($atividade->Descricao))

                            <div class="mt-3 text-muted">

                                {{ $atividade->Descricao }}

                            </div>

                        @endif

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-clock-history fs-1 text-muted"></i>

                    <h5 class="mt-3">

                        Nenhuma atividade registrada

                    </h5>

                    <p class="text-muted mb-0">

                        As movimentações do sistema aparecerão aqui.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>
