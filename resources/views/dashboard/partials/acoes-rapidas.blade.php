<div class="col-12">

    <div class="mb-3">

        <h5 class="fw-bold mb-1">

            <i class="bi bi-lightning-charge-fill text-warning me-2"></i>

            Ações Rápidas

        </h5>

        <small class="text-muted">

            Acesse rapidamente as principais funcionalidades do sistema.

        </small>

    </div>

    <div class="row g-4">

        {{-- Nova Devolução --}}
        <div class="col-xl-3 col-lg-6">

            <a
                href="{{ route('devolucoes.create') }}"
                class="dashboard-shortcut">

                <div class="dashboard-shortcut-icon bg-primary-subtle text-primary">

                    <i class="bi bi-plus-circle-fill"></i>

                </div>

                <h6 class="mt-3 mb-2">

                    Nova Devolução

                </h6>

                <p class="text-muted small mb-0">

                    Registrar uma nova devolução no sistema.

                </p>

            </a>

        </div>

        {{-- Gerenciar --}}
        <div class="col-xl-3 col-lg-6">

            <a
                href="{{ route('devolucoes.index') }}"
                class="dashboard-shortcut">

                <div class="dashboard-shortcut-icon bg-success-subtle text-success">

                    <i class="bi bi-box-seam-fill"></i>

                </div>

                <h6 class="mt-3 mb-2">

                    Devoluções

                </h6>

                <p class="text-muted small mb-0">

                    Consultar e gerenciar todas as devoluções.

                </p>

            </a>

        </div>

        {{-- Auditoria --}}
        <div class="col-xl-3 col-lg-6">

            <a
                href="{{ route('auditoria.index') }}"
                class="dashboard-shortcut">

                <div class="dashboard-shortcut-icon bg-info-subtle text-info">

                    <i class="bi bi-clock-history"></i>

                </div>

                <h6 class="mt-3 mb-2">

                    Auditoria

                </h6>

                <p class="text-muted small mb-0">

                    Visualizar todas as ações realizadas.

                </p>

            </a>

        </div>

        {{-- Relatórios --}}
        <div class="col-xl-3 col-lg-6">

            <a
                href="{{ route('relatorios.index') }}"
                class="dashboard-shortcut">

                <div class="dashboard-shortcut-icon bg-warning-subtle text-warning">

                    <i class="bi bi-file-earmark-bar-graph-fill"></i>

                </div>

                <h6 class="mt-3 mb-2">

                    Relatórios

                </h6>

                <p class="text-muted small mb-0">

                    Exportar indicadores e relatórios.

                </p>

            </a>

        </div>

    </div>

</div>
