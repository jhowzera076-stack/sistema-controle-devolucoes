<div class="col-xl-4">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-white border-0">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-pie-chart-fill text-success me-2"></i>

                        Comparação Mensal

                    </h5>

                    <small class="text-muted">

                        Mês atual x mês anterior

                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            <div
                id="graficoComparacao"
                style="height:320px;">
            </div>

            <hr>

            <div class="row text-center">

                <div class="col-6">

                    <small class="text-muted">

                        Este mês

                    </small>

                    <h3 class="fw-bold text-primary mt-2">

                        {{ $comparacaoMensal['atual'] }}

                    </h3>

                </div>

                <div class="col-6">

                    <small class="text-muted">

                        Mês anterior

                    </small>

                    <h3 class="fw-bold text-secondary mt-2">

                        {{ $comparacaoMensal['anterior'] }}

                    </h3>

                </div>

            </div>

        </div>

    </div>

</div>
