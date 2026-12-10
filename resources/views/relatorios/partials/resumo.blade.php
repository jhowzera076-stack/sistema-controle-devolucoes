<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            <i class="bi bi-clipboard-data me-2"></i>

            Resumo Executivo

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3">

                <small class="text-muted">
                    Período
                </small>

                <h6 class="fw-bold">
                    {{ request('dataInicio') ?: 'Início' }}
                    —
                    {{ request('dataFim') ?: 'Hoje' }}
                </h6>

            </div>

            <div class="col-md-3">

                <small class="text-muted">
                    Status
                </small>

                <h6 class="fw-bold">

                    @if(request('status'))
                        {{ request('status') }}
                    @else
                        Todos
                    @endif

                </h6>

            </div>

            <div class="col-md-3">

                <small class="text-muted">
                    Marketplace
                </small>

                <h6 class="fw-bold">

                    {{ request('marketplace') ?: 'Todos' }}

                </h6>

            </div>

            <div class="col-md-3">

                <small class="text-muted">
                    Registros
                </small>

                <h6 class="fw-bold text-primary">

                    {{ $cards['total'] }}

                </h6>

            </div>

        </div>

    </div>

</div>
