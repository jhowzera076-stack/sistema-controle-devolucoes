<div class="col-xl-6">

    <div class="card border-0 shadow-sm h-100">

        <div class="card-header bg-white border-0">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="mb-1">

                        <i class="bi bi-exclamation-circle text-danger me-2"></i>

                        Ranking de Motivos

                    </h5>

                    <small class="text-muted">

                        Principais motivos das devoluções

                    </small>

                </div>

            </div>

        </div>

        <div class="card-body">

            @forelse($rankingMotivos as $motivo)

                @php

                    $maior = max($rankingMotivos->max('total'),1);

                    $percentual = ($motivo->total / $maior) * 100;

                @endphp

                <div class="mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <div>

                            <div class="fw-semibold">

                                {{ $motivo->Motivo }}

                            </div>

                            <small class="text-muted">

                                {{ $motivo->total }} ocorrência(s)

                            </small>

                        </div>

                        <span class="badge bg-danger">

                            {{ $motivo->total }}

                        </span>

                    </div>

                    <div class="progress dashboard-progress">

                        <div
                            class="progress-bar bg-danger"
                            role="progressbar"
                            style="width: {{ $percentual }}%">

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="bi bi-emoji-smile fs-1 text-success"></i>

                    <h6 class="mt-3">

                        Nenhum motivo registrado

                    </h6>

                    <p class="text-muted mb-0">

                        Ainda não existem devoluções cadastradas.

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>
