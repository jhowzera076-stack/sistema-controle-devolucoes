<aside class="sidebar">

    <div>

        <div class="logo-area">

            <h3>
                Devoluções
            </h3>

            <span>
                Sistema de Devoluções
            </span>

        </div>

        <div class="menu">

            <span class="menu-label">

                MENU

            </span>

            {{-- Página Inicial --}}
            @if(auth()->user()->possuiPermissao('Dashboard.Visualizar'))

                <a href="{{ route('dashboard') }}">

                    <i class="fa-solid fa-house"></i>

                    <span>

                        Página Inicial

                    </span>

                </a>

            @endif

            {{-- Devoluções --}}
            @if(auth()->user()->possuiPermissao('Devolucoes.Visualizar'))

                <a href="{{ route('devolucoes.index') }}">

                    <i class="fa-solid fa-box-open"></i>

                    <span>

                        Devoluções

                    </span>

                    <span class="menu-badge">

                        {{ \App\Models\Devolucao::count() }}

                    </span>

                </a>

            @endif

            {{-- Cadastros --}}
            @if(auth()->user()->possuiPermissao('Usuarios.Visualizar'))

                <a href="{{ route('usuarios.index') }}">

                    <i class="fa-solid fa-users"></i>

                    <span>

                        Cadastros

                    </span>

                </a>

            @endif

            {{-- Auditoria --}}
            @if(auth()->user()->possuiPermissao('Auditoria.Visualizar'))

                <a href="{{ route('auditoria.index') }}">

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    <span>

                        Auditoria

                    </span>

                </a>

            @endif

            {{-- Relatórios --}}
            @if(auth()->user()->possuiPermissao('Relatorios.Visualizar'))

                <a href="{{ route('relatorios.index') }}">

                    <i class="fa-solid fa-chart-column"></i>

                    <span>

                        Relatórios

                    </span>

                </a>

            @endif

        </div>

    </div>

    <div class="sidebar-footer">

        <div class="usuario-box">

            <div class="usuario-nome">

                {{ auth()->user()->Nome }}

            </div>

            <div class="usuario-perfil">

                {{ auth()->user()->Perfil }}

            </div>

        </div>

        {{-- Logout --}}
        <form
            action="{{ route('logout') }}"
            method="POST">

            @csrf

            <button
                type="submit"
                class="btn-sair">

                <i class="fa-solid fa-right-from-bracket"></i>

                <span>

                    Sair

                </span>

            </button>

        </form>

    </div>

</aside>
