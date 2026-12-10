<div class="col-xl-8">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-white border-0">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-graph-up-arrow text-primary me-2"></i>

                        Evolução das Devoluções

                    </h5>

                    <small class="text-muted">

                        Últimos 30 dias

                    </small>

                </div>

                <span class="badge bg-primary">

                    {{ $evolucaoDiaria->count() }} dias

                </span>

            </div>

        </div>

        <div class="card-body">

            <div id="graficoEvolucao" style="height:350px;"></div>

        </div>

    </div>

</div>
