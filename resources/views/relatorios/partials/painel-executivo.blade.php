<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            {{-- Informações do relatório --}}
            <div class="col-lg-5">

                <h4 class="fw-bold mb-1">

                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>

                    Relatório de Devoluções

                </h4>

                <div class="text-muted small">

                    Indicadores das devoluções cadastradas.

                </div>

                <div class="mt-3">

                    <span class="badge bg-light text-dark border me-2">

                        <i class="bi bi-calendar3"></i>

                        {{ request('DataInicio') ?: '--/--/----' }}

                        até

                        {{ request('DataFim') ?: '--/--/----' }}

                    </span>

                </div>

            </div>

            {{-- Indicadores rápidos --}}
            <div class="col-lg-4 mt-4 mt-lg-0">

                <div class="row text-center">

                    <div class="col-6">

                        <div class="border rounded py-3">

                            <div class="text-muted small">
                                Total Filtrado
                            </div>

                            <h4 class="fw-bold mb-0">

                                {{ $cards['total'] }}

                            </h4>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="border rounded py-3">

                            <div class="text-muted small">
                                Marketplaces
                            </div>

                            <h4 class="fw-bold mb-0">

                                {{ $cards['marketplaces'] }}

                            </h4>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Ações --}}
            <div class="col-lg-3 text-lg-end mt-4 mt-lg-0">

                <div class="d-grid gap-2">

                    <a href="#"
                       class="btn btn-success">

                        <i class="bi bi-file-earmark-excel"></i>

                        Exportar Excel

                    </a>

                    <a href="#"
                       class="btn btn-danger">

                        <i class="bi bi-file-earmark-pdf"></i>

                        Exportar PDF

                    </a>

                    <button
                        type="button"
                        class="btn btn-outline-primary"
                        onclick="location.reload()">

                        <i class="bi bi-arrow-clockwise"></i>

                        Atualizar

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>
