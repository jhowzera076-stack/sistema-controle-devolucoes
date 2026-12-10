<div class="mb-3 d-flex justify-content-between align-items-center">

    {{-- Registrar --}}
    <a
        href="{{ route('devolucoes.create') }}"
        class="btn btn-primary">

        <i class="bi bi-plus-circle me-2"></i>

        Registrar Devolução

    </a>

    <div class="d-flex gap-2">

        <div class="dropdown">

            <button
                class="btn btn-outline-secondary dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">

                <i class="bi bi-folder2-open me-2"></i>

                Dados

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                {{-- Importar Excel --}}
                <li>

                    <a
                        href="{{ route('importacoes.devolucoes') }}"
                        class="dropdown-item">

                        <i class="bi bi-upload me-2"></i>

                        Importar Excel

                    </a>

                </li>

                <li>

                    <hr class="dropdown-divider">

                </li>

                {{-- Exportar Excel --}}
                <li>

                    <a
                        href="{{ route('exportacoes.devolucoes', request()->query()) }}"
                        class="dropdown-item">

                        <i class="bi bi-file-earmark-excel me-2 text-success"></i>

                        Exportar Excel

                    </a>

                </li>

            </ul>

        </div>

        <div class="dropdown">

            <button
                class="btn btn-outline-secondary dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false">

                <i class="bi bi-graph-up-arrow me-2"></i>

                Relatórios

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <a
                        href="{{ route('relatorios.index') }}"
                        class="dropdown-item">

                        <i class="bi bi-bar-chart-line me-2"></i>

                        Relatório Executivo

                    </a>

                </li>

            </ul>

        </div>

    </div>

</div>
