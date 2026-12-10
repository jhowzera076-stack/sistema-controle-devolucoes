<div class="mb-4">

    <h2 class="fw-bold mb-1">

        Dashboard de Devoluções

    </h2>

</div>

<div class="row g-3 mb-4">

    {{-- Total --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <small class="text-muted">

                    Total de Devoluções

                </small>

                <h3 class="fw-bold mb-1">

                    {{ $dashboard['total'] ?? 0 }}

                </h3>

                <small class="text-muted">

                    vs mês anterior:
                    {{ $dashboard['totalMesAnterior'] ?? 0 }}

                </small>

                @php
                    $trend = $dashboard['trendTotal'] ?? 0;
                @endphp

                <div class="mt-2 fw-semibold {{ $trend >= 0 ? 'text-danger' : 'text-success' }}">

                    {{ $trend >= 0 ? '▲' : '▼' }}

                    {{ number_format(abs($trend),1,',','.') }}%

                </div>

            </div>

        </div>

    </div>

    {{-- Pendentes --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <small class="text-muted">

                    Pendentes

                </small>

                <h3 class="fw-bold mb-1">

                    {{ $dashboard['pendentes'] ?? 0 }}

                </h3>

                <div class="mt-2 fw-semibold text-warning">

                    <i class="bi bi-hourglass-split"></i>

                    Em aberto

                </div>

            </div>

        </div>

    </div>

    {{-- Recebidos --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <small class="text-muted">

                    Recebidos

                </small>

                <h3 class="fw-bold mb-1">

                    {{ $dashboard['recebidos'] ?? 0 }}

                </h3>

                <div class="mt-2 fw-semibold text-primary">

                    <i class="bi bi-box-seam"></i>

                    Aguardando conclusão

                </div>

            </div>

        </div>

    </div>

    {{-- Concluídas --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <small class="text-muted">

                    Concluídas

                </small>

                <h3 class="fw-bold mb-1">

                    {{ $dashboard['concluidas'] ?? 0 }}

                </h3>

                <div class="mt-2 fw-semibold text-success">

                    <i class="bi bi-check-circle-fill"></i>

                    Finalizadas

                </div>

            </div>

        </div>

    </div>

