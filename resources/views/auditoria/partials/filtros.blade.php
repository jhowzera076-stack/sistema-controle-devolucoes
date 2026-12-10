<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form
            method="GET"
            action="{{ route('auditoria.index') }}">

            <div class="row g-3">

                {{-- Usuário --}}
                <div class="col-lg-3">

                    <label class="form-label">

                        Usuário

                    </label>

                    <input
                        type="text"
                        name="usuario"
                        class="form-control"
                        value="{{ request('usuario') }}"
                        placeholder="Pesquisar usuário">

                </div>

                {{-- Evento --}}
                <div class="col-lg-3">

                    <label class="form-label">

                        Evento

                    </label>

                    <input
                        type="text"
                        name="evento"
                        class="form-control"
                        value="{{ request('evento') }}"
                        placeholder="Pesquisar evento">

                </div>

                {{-- Módulo --}}
                <div class="col-lg-2">

                    <label class="form-label">

                        Módulo

                    </label>

                    <select
                        name="modulo"
                        class="form-select">

                        <option value="">

                            Todos

                        </option>

                        <option
                            value="Sistema"
                            @selected(request('modulo') == 'Sistema')>

                            Sistema

                        </option>

                        <option
                            value="Usuários"
                            @selected(request('modulo') == 'Usuários')>

                            Usuários

                        </option>

                        <option
                            value="Permissões"
                            @selected(request('modulo') == 'Permissões')>

                            Permissões

                        </option>

                        <option
                            value="Devoluções"
                            @selected(request('modulo') == 'Devoluções')>

                            Devoluções

                        </option>

                        <option
                            value="Relatórios"
                            @selected(request('modulo') == 'Relatórios')>

                            Relatórios

                        </option>

                    </select>

                </div>

                {{-- Ação --}}
                <div class="col-lg-2">

                    <label class="form-label">

                        Ação

                    </label>

                    <select
                        name="acao"
                        class="form-select">

                        <option value="">

                            Todas

                        </option>

                        <option value="Login" @selected(request('acao') == 'Login')>

                            Login

                        </option>

                        <option value="Logout" @selected(request('acao') == 'Logout')>

                            Logout

                        </option>

                        <option value="Cadastrar" @selected(request('acao') == 'Cadastrar')>

                            Cadastrar

                        </option>

                        <option value="Editar" @selected(request('acao') == 'Editar')>

                            Editar

                        </option>

                        <option value="Excluir" @selected(request('acao') == 'Excluir')>

                            Excluir

                        </option>

                        <option value="Receber" @selected(request('acao') == 'Receber')>

                            Receber

                        </option>

                        <option value="Concluir" @selected(request('acao') == 'Concluir')>

                            Concluir

                        </option>

                        <option value="Alterar Status" @selected(request('acao') == 'Alterar Status')>

                            Alterar Status

                        </option>

                        <option value="Alterar Senha" @selected(request('acao') == 'Alterar Senha')>

                            Alterar Senha

                        </option>

                        <option value="Alterar Permissões" @selected(request('acao') == 'Alterar Permissões')>

                            Alterar Permissões

                        </option>

                    </select>

                </div>

                {{-- Data --}}
                <div class="col-lg-2">

                    <label class="form-label">

                        Data

                    </label>

                    <input
                        type="date"
                        name="data"
                        class="form-control"
                        value="{{ request('data') }}">

                </div>

            </div>

            <div class="row mt-3">

                <div class="col text-end">

                    <a
                        href="{{ route('auditoria.index') }}"
                        class="btn btn-outline-secondary">

                        <i class="bi bi-arrow-clockwise me-2"></i>

                        Limpar

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-search me-2"></i>

                        Pesquisar

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
