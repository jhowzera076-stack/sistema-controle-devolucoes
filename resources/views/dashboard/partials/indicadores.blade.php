<div class="row g-4 mb-4">

    {{-- Total --}}
    <div class="col-xl-3 col-md-6">

        <a href="{{ route('devolucoes.index') }}" class="text-decoration-none">

            <div class="card dashboard-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div>

                            <small class="text-uppercase text-muted fw-semibold">

                                Total de Devoluções

                            </small>

                        </div>

                        <div class="dashboard-card-icon bg-primary-subtle text-primary">

                            <i class="bi bi-box-seam"></i>

                        </div>

                    </div>

                    <h1 class="display-6 fw-bold mb-3">

                        {{ $cards['total'] }}

                    </h1>

                    <span class="text-muted">

                        Total cadastrado no sistema

                    </span>

                </div>

            </div>

        </a>

    </div>

    {{-- Pendentes --}}
    <div class="col-xl-3 col-md-6">

        <a href="{{ route('devolucoes.index',['status'=>0]) }}" class="text-decoration-none">

            <div class="card dashboard-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <small class="text-uppercase text-muted fw-semibold">

                            Pendentes

                        </small>

                        <div class="dashboard-card-icon bg-warning-subtle text-warning">

                            <i class="bi bi-hourglass-split"></i>

                        </div>

                    </div>

                    <h1 class="display-6 fw-bold text-warning mb-3">

                        {{ $cards['pendentes'] }}

                    </h1>

                    <span class="text-muted">

                        Aguardando recebimento

                    </span>

                </div>

            </div>

        </a>

    </div>

    {{-- Recebidas --}}
    <div class="col-xl-3 col-md-6">

        <a href="{{ route('devolucoes.index',['status'=>1]) }}" class="text-decoration-none">

            <div class="card dashboard-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <small class="text-uppercase text-muted fw-semibold">

                            Recebidas

                        </small>

                        <div class="dashboard-card-icon bg-info-subtle text-info">

                            <i class="bi bi-box-arrow-in-down"></i>

                        </div>

                    </div>

                    <h1 class="display-6 fw-bold text-info mb-3">

                        {{ $cards['recebidas'] }}

                    </h1>

                    <span class="text-muted">

                        Em processamento

                    </span>

                </div>

            </div>

        </a>

    </div>

    {{-- Concluídas --}}
    <div class="col-xl-3 col-md-6">

        <a href="{{ route('devolucoes.index',['status'=>2]) }}" class="text-decoration-none">

            <div class="card dashboard-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <small class="text-uppercase text-muted fw-semibold">

                            Concluídas

                        </small>

                        <div class="dashboard-card-icon bg-success-subtle text-success">

                            <i class="bi bi-check-circle"></i>

                        </div>

                    </div>

                    <h1 class="display-6 fw-bold text-success mb-3">

                        {{ $cards['concluidas'] }}

                    </h1>

                    <span class="text-muted">

                        Finalizadas

                    </span>

                </div>

            </div>

        </a>

    </div>

</div>
