<div class="row g-3 mb-4">

    {{-- Total --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Total de Devoluções
                        </small>

                        <h2 class="fw-bold mb-0">
                            {{ $cards['total'] }}
                        </h2>

                    </div>

                    <i class="bi bi-box-seam fs-1 text-primary opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Total de devoluções encontradas conforme os filtros aplicados.
                </p>

            </div>

        </div>

    </div>

    {{-- Pendentes --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Pendentes
                        </small>

                        <h2 class="fw-bold text-warning mb-0">
                            {{ $cards['pendentes'] }}
                        </h2>

                    </div>

                    <i class="bi bi-hourglass-split fs-1 text-warning opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Aguardando recebimento físico no estoque.
                </p>

            </div>

        </div>

    </div>

    {{-- Recebidas --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Recebidas
                        </small>

                        <h2 class="fw-bold text-primary mb-0">
                            {{ $cards['recebidas'] }}
                        </h2>

                    </div>

                    <i class="bi bi-box-arrow-in-down fs-1 text-primary opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Recebidas e aguardando conclusão do processo.
                </p>

            </div>

        </div>

    </div>

    {{-- Concluídas --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Concluídas
                        </small>

                        <h2 class="fw-bold text-success mb-0">
                            {{ $cards['concluidas'] }}
                        </h2>

                    </div>

                    <i class="bi bi-check-circle fs-1 text-success opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Processo de devolução finalizado.
                </p>

            </div>

        </div>

    </div>

        {{-- Marketplaces --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Marketplaces
                        </small>

                        <h2 class="fw-bold text-primary mb-0">
                            {{ $cards['marketplaces'] }}
                        </h2>

                    </div>

                    <i class="bi bi-shop fs-1 text-primary opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Marketplaces presentes no resultado filtrado.
                </p>

            </div>

        </div>

    </div>

    {{-- Fraudes --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Fraudes
                        </small>

                        <h2 class="fw-bold text-danger mb-0">
                            {{ $cards['fraudes'] }}
                        </h2>

                    </div>

                    <i class="bi bi-shield-exclamation fs-1 text-danger opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Casos confirmados como fraude.
                </p>

            </div>

        </div>

    </div>

    {{-- Score Médio --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Score Médio
                        </small>

                        <h2 class="fw-bold text-secondary mb-0">
                            {{ number_format($cards['scoreMedio'], 1, ',', '.') }}
                        </h2>

                    </div>

                    <i class="bi bi-speedometer2 fs-1 text-secondary opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Média do score de risco calculado pela IA.
                </p>

            </div>

        </div>

    </div>

    {{-- Tempo Médio Conclusão --}}
    <div class="col-xl-3 col-lg-6 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <div>

                        <small class="text-muted d-block">
                            Tempo Médio Conclusão
                        </small>

                        <h2 class="fw-bold text-success mb-0">
                            {{ number_format($cards['tempoConclusao'], 1, ',', '.') }}h
                        </h2>

                    </div>

                    <i class="bi bi-stopwatch fs-1 text-success opacity-75"></i>

                </div>

                <hr class="my-2">

                <p class="text-muted small mb-0">
                    Tempo médio entre o recebimento e a conclusão das devoluções.
                </p>

            </div>

        </div>

    </div>

</div>
