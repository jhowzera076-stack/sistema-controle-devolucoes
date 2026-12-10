<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <form
            method="GET"
            action="{{ route('devolucoes.index') }}">

            <div class="row g-3">

                {{-- Cliente --}}
                <div class="col-md-3">

                    <input
                        type="text"
                        name="nome"
                        class="form-control"
                        value="{{ request('nome') }}"
                        placeholder="Cliente">

                </div>

                {{-- Marketplace --}}
                <div class="col-md-2">

                    <input
                        type="text"
                        name="marketplace"
                        class="form-control"
                        value="{{ request('marketplace') }}"
                        placeholder="Marketplace">

                </div>

                {{-- CPF --}}
                <div class="col-md-2">

                    <input
                        type="text"
                        name="cpf"
                        class="form-control"
                        value="{{ request('cpf') }}"
                        placeholder="CPF">

                </div>

                {{-- Pedido --}}
                <div class="col-md-2">

                    <input
                        type="text"
                        name="pedido"
                        class="form-control"
                        value="{{ request('pedido') }}"
                        placeholder="Pedido">

                </div>

                {{-- NF Entrada --}}
                <div class="col-md-2">

                    <input
                        type="text"
                        name="notaFiscal"
                        class="form-control"
                        value="{{ request('notaFiscal') }}"
                        placeholder="NF Entrada">

                </div>

                {{-- Nota Transferência --}}
                <div class="col-md-2">

                    <input
                        type="text"
                        name="notaTransferencia"
                        class="form-control"
                        value="{{ request('notaTransferencia') }}"
                        placeholder="N.T">

                </div>

                {{-- Status --}}
                <div class="col-md-2">

                    <select
                        name="status"
                        class="form-select">

                        <option value="">Todos Status</option>

                        <option
                            value="0"
                            @selected(request('status') == '0')>

                            Pendente

                        </option>

                        <option
                            value="1"
                            @selected(request('status') == '1')>

                            Recebido

                        </option>

                        <option
                            value="2"
                            @selected(request('status') == '2')>

                            Concluído

                        </option>

                    </select>

                </div>

                {{-- SLA --}}
                <div class="col-md-2">

                    <select
                        name="filtroSla"
                        class="form-select">

                        <option value="">Todos SLA</option>

                        <option
                            value="verde"
                            @selected(request('filtroSla') == 'verde')>

                            Dentro do SLA

                        </option>

                        <option
                            value="amarelo"
                            @selected(request('filtroSla') == 'amarelo')>

                            Atenção

                        </option>

                        <option
                            value="vermelho"
                            @selected(request('filtroSla') == 'vermelho')>

                            Atrasadas

                        </option>

                    </select>

                </div>

                {{-- Data Inicial --}}
                <div class="col-md-2">

                    <input
                        type="date"
                        name="dataInicio"
                        class="form-control"
                        value="{{ request('dataInicio') }}">

                </div>

                {{-- Data Final --}}
                <div class="col-md-2">

                    <input
                        type="date"
                        name="dataFim"
                        class="form-control"
                        value="{{ request('dataFim') }}">

                </div>

                {{-- Botões --}}
                <div class="col-md-4 d-flex align-items-end gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-search me-1"></i>

                        Filtrar

                    </button>

                    <a
                        href="{{ route('devolucoes.index') }}"
                        class="btn btn-outline-secondary">

                        <i class="bi bi-x-circle me-1"></i>

                        Limpar

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>
