<div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

    {{-- Novo Usuário --}}
    <a
        href="{{ route('usuarios.create') }}"
        class="btn btn-primary px-4">

        <i class="bi bi-person-plus-fill me-2"></i>

        Novo Usuário

    </a>

    <div class="d-flex gap-2">

        {{-- Exportar --}}
        <div class="dropdown">

            <button
                class="btn btn-outline-success dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown">

                <i class="bi bi-download me-2"></i>

                Exportar

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <a
                        href="#"
                        class="dropdown-item">

                        <i class="bi bi-file-earmark-excel text-success me-2"></i>

                        Exportar Excel

                    </a>

                </li>

                <li>

                    <a
                        href="#"
                        class="dropdown-item">

                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>

                        Exportar PDF

                    </a>

                </li>

            </ul>

        </div>

        {{-- Relatórios --}}
        <div class="dropdown">

            <button
                class="btn btn-outline-info dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown">

                <i class="bi bi-bar-chart-line-fill me-2"></i>

                Relatórios

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>

                    <a
                        href="#"
                        class="dropdown-item">

                        <i class="bi bi-people me-2"></i>

                        Usuários

                    </a>

                </li>

                <li>

                    <a
                        href="#"
                        class="dropdown-item">

                        <i class="bi bi-person-badge me-2"></i>

                        Perfis

                    </a>

                </li>

                <li>

                    <a
                        href="#"
                        class="dropdown-item">

                        <i class="bi bi-diagram-3 me-2"></i>

                        Setores

                    </a>

                </li>

            </ul>

        </div>

    </div>

</div>
