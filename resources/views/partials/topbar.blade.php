<header class="topbar">

    <div>

        <h2>

            @yield('page-title', 'Controle Operacional')

        </h2>

        <span>

            Controle de Devoluções

        </span>

    </div>

    <div class="d-flex align-items-center gap-4">

        {{-- Data atual --}}
        <div class="text-end">

            <small class="text-muted d-block">

                Data

            </small>

            <strong>

                {{ now()->format('d/m/Y') }}

            </strong>

        </div>

        {{-- Usuário logado --}}
        <div class="text-end">

            <small class="text-muted d-block">

                Usuário

            </small>

            <strong>

                {{ auth()->user()->Nome }}

            </strong>

        </div>

    </div>

</header>
