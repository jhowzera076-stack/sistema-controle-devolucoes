<div class="card shadow-sm border-0 mb-4">

    <div class="card-body">

        <div class="row align-items-center">

            {{-- Informações --}}
            <div class="col-lg-5">

                <div class="d-flex align-items-center">

                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">

                        <i class="bi bi-bar-chart-line-fill fs-3 text-primary"></i>

                    </div>

                    <div>

                        <h4 class="fw-bold mb-1">
                            Painel Executivo
                        </h4>

                    </div>

                </div>

            </div>

            {{-- Indicadores --}}
            <div class="col-lg-4 mt-4 mt-lg-0">

                <div class="row g-3">

                    <div class="col-6">

                        <div class="border rounded-3 text-center py-3 h-100">

                            <small class="text-muted d-block">
                                Total Filtrado
                            </small>

                            <h3 class="fw-bold text-primary mb-0">
                                {{ $cards['total'] }}
                            </h3>

                        </div>

                    </div>

                    <div class="col-6">

                        <div class="border rounded-3 text-center py-3 h-100">

                            <small class="text-muted d-block">
                                Marketplaces
                            </small>

                            <h3 class="fw-bold text-success mb-0">
                                {{ $cards['marketplaces'] }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Ações --}}
            <div class="col-lg-3 mt-4 mt-lg-0">

                <div class="d-grid gap-2">

                    <button
                        type="button"
                        id="btnExportarPdf"
                        class="btn btn-danger">

                        <i class="bi bi-file-earmark-pdf me-2"></i>

                        Exportar PDF

                    </button>

                    <div class="d-flex gap-2">

                        <button
                            type="button"
                            class="btn btn-outline-secondary flex-fill"
                            onclick="window.print()">

                            <i class="bi bi-printer"></i>

                        </button>

                        <button
                            type="button"
                            class="btn btn-outline-primary flex-fill"
                            onclick="location.reload()">

                            <i class="bi bi-arrow-clockwise"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="row text-center">

            <div class="col-md-4">

                <small class="text-muted d-block">
                    Período
                </small>

                <strong>

                    @if(!empty($periodo['inicio']) && !empty($periodo['fim']))

                        {{ \Carbon\Carbon::parse($periodo['inicio'])->format('d/m/Y') }}
                        até
                        {{ \Carbon\Carbon::parse($periodo['fim'])->format('d/m/Y') }}

                    @else

                        Todo o período

                    @endif

                </strong>

            </div>

            <div class="col-md-4">

                <small class="text-muted d-block">
                    Atualização
                </small>

                <strong>
                    {{ $ultimaAtualizacao->format('d/m/Y H:i') }}
                </strong>

            </div>

            <div class="col-md-4">

                <small class="text-muted d-block">
                    Situação
                </small>

                <span class="badge bg-success">
                    Dados Atualizados
                </span>

            </div>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('btnExportarPdf');

    if (!btn) {
        return;
    }

    btn.addEventListener('click', async function () {

        console.log('Botão PDF clicado');

        if (typeof obterGraficosBase64 !== 'function') {
            alert('A função obterGraficosBase64() não foi encontrada.');
            console.error('obterGraficosBase64() não existe.');
            return;
        }

        const imagens = await obterGraficosBase64();

        console.log(imagens);

        const form = document.createElement('form');

        form.method = 'POST';
        form.action = "{{ route('relatorios.pdf') }}";
        form.target = '_blank';

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = "{{ csrf_token() }}";

        form.appendChild(token);

        Object.entries(imagens).forEach(([nome, imagem]) => {

            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = `graficos[${nome}]`;
            input.value = imagem;

            form.appendChild(input);

        });

        const params = new URLSearchParams(window.location.search);

        params.forEach((valor, chave) => {

            const input = document.createElement('input');

            input.type = 'hidden';
            input.name = chave;
            input.value = valor;

            form.appendChild(input);

        });

        document.body.appendChild(form);

        form.submit();

        document.body.removeChild(form);

    });

});

</script>
