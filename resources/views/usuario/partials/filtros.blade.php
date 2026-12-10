<form
    method="GET"
    action="{{ route('usuarios.index') }}"
    class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="row g-3 align-items-end">

            {{-- Nome --}}
            <div class="col-lg-4">

                <label class="form-label">

                    Nome

                </label>

                <input
                    type="text"
                    name="nome"
                    class="form-control"
                    value="{{ request('nome') }}"
                    placeholder="Pesquisar pelo nome">

            </div>

            {{-- Perfil --}}
            <div class="col-lg-2">

                <label class="form-label">

                    Perfil

                </label>

                <select
                    name="perfil"
                    class="form-select">

                    <option value="">

                        Todos

                    </option>

                    <option
                        value="Administrador"
                        @selected(request('perfil') == 'Administrador')>

                        Administrador

                    </option>

                    <option
                        value="Usuario"
                        @selected(request('perfil') == 'Usuario')>

                        Usuário

                    </option>

                </select>

            </div>

            {{-- Setor --}}
            <div class="col-lg-3">

                <label class="form-label">

                    Setor

                </label>

                <select
                    name="setor"
                    class="form-select">

                    <option value="">

                        Todos

                    </option>

                    <option
                        value="SAC"
                        @selected(request('setor') == 'SAC')>

                        SAC

                    </option>

                    <option
                        value="OPERACIONAL"
                        @selected(request('setor') == 'OPERACIONAL')>

                        Operacional

                    </option>

                    <option
                        value="FISCAL"
                        @selected(request('setor') == 'FISCAL')>

                        Fiscal

                    </option>

                    <option
                        value="ADMINISTRADOR"
                        @selected(request('setor') == 'ADMINISTRADOR')>

                        Administrador

                    </option>

                </select>

            </div>

            {{-- Status --}}
            <div class="col-lg-3">

                <label class="form-label">

                    Status

                </label>

                <select
                    name="ativo"
                    class="form-select">

                    <option value="">

                        Todos

                    </option>

                    <option
                        value="1"
                        @selected(request('ativo') == '1')>

                        Ativo

                    </option>

                    <option
                        value="0"
                        @selected(request('ativo') == '0')>

                        Inativo

                    </option>

                </select>

            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">

            <a
                href="{{ route('usuarios.index') }}"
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
