<div class="row g-3 mb-4">

    {{-- Total de Eventos --}}
    <div class="col-xl-3 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Total de Eventos

                    </small>

                    <h2 class="fw-bold mb-0 mt-2">

                        {{ number_format($cards['total'], 0, ',', '.') }}

                    </h2>

                </div>

                <div
                    class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:60px;height:60px;">

                    <i class="bi bi-clock-history fs-3 text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Eventos Hoje --}}
    <div class="col-xl-3 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Eventos Hoje

                    </small>

                    <h2 class="fw-bold text-success mb-0 mt-2">

                        {{ number_format($cards['hoje'], 0, ',', '.') }}

                    </h2>

                </div>

                <div
                    class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:60px;height:60px;">

                    <i class="bi bi-calendar-check fs-3 text-success"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Usuários Diferentes --}}
    <div class="col-xl-3 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Usuários Diferentes

                    </small>

                    <h2 class="fw-bold text-warning mb-0 mt-2">

                        {{ number_format($cards['usuarios'], 0, ',', '.') }}

                    </h2>

                </div>

                <div
                    class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:60px;height:60px;">

                    <i class="bi bi-people-fill fs-3 text-warning"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- Último Registro --}}
    <div class="col-xl-3 col-md-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">

                        Último Registro

                    </small>

                    <h6 class="fw-bold mt-2 mb-0">

                        {{ $cards['ultimo']?->DataRegistro?->format('d/m/Y H:i') ?? '-' }}

                    </h6>

                </div>

                <div
                    class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="width:60px;height:60px;">

                    <i class="bi bi-activity fs-3 text-info"></i>

                </div>

            </div>

        </div>

    </div>

</div>
