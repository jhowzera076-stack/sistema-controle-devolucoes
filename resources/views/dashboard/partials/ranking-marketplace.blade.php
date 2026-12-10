<div class="col-xl-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-white border-0">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-shop text-primary me-2"></i>

                        Ranking por Marketplace

                    </h5>

                    <small class="text-muted">

                        Quantidade de devoluções por canal

                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            @forelse($rankingMarketplace as $marketplace)

                @php

                    $total = max($rankingMarketplace->max('total'), 1);

                    $percentual = ($marketplace->total / $total) * 100;

                @endphp

                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <div class="d-flex align-items-center">

                            <div
                                class="dashboard-marketplace-icon bg-primary-subtle text-primary me-3">

                                {{ strtoupper(substr($marketplace->Marketplace,0,1)) }}

                            </div>

                            <div>

                                <div class="fw-semibold">

                                    {{ $marketplace->Marketplace }}

                                </div>

                                <small class="text-muted">

                                    {{ $marketplace->total }} devoluções

                                </small>

                            </div>

                        </div>

                        <span class="fw-bold">

                            {{ number_format($percentual,1,',','.') }}%

                        </span>

                    </div>

                    <div class="progress dashboard-progress">

                        <div
                            class="progress-bar"

                            role="progressbar"

                            style="width: {{ $percentual }}%;">

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-bar-chart fs-1 text-muted"></i>

                    <p class="text-muted mt-3 mb-0">

                        Nenhum registro encontrado.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>
