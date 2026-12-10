<form method="GET" class="card shadow-sm mb-4">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-2">

                <label class="form-label">Data Inicial</label>

                <input type="date" name="dataInicio" class="form-control" value="{{ request('dataInicio') }}">

            </div>

            <div class="col-md-2">

                <label class="form-label">Data Final</label>

                <input type="date" name="dataFim" class="form-control" value="{{ request('dataFim') }}">

            </div>

            <div class="col-md-2">

                <label class="form-label">Status</label>

                <select name="status" class="form-select">

                    <option value="">Todos</option>

                    <option value="0">Pendente</option>

                    <option value="1">Recebido</option>

                    <option value="2">Concluído</option>

                </select>

            </div>

            <div class="col-md-3">

                <label class="form-label">

                    Marketplace

                </label>

                <select name="marketplace" class="form-select">

                    <option value="">

                        Todos

                    </option>

                    @foreach ($marketplaces as $marketplace)
                        <option value="{{ $marketplace }}" @selected(request('marketplace') == $marketplace)>

                            {{ strtoupper($marketplace) }}

                        </option>
                    @endforeach

                </select>

            </div>

            <div class="col-md-3 d-flex align-items-end">

                <button class="btn btn-primary me-2">

                    <i class="bi bi-search"></i>

                    Filtrar

                </button>

                <a href="{{ route('relatorios.index') }}" class="btn btn-outline-secondary">

                    Limpar

                </a>

            </div>

        </div>

    </div>

</form>
