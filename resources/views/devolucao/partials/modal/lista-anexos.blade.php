@if($arquivos->isEmpty())

    <div class="text-center py-5">

        <i
            class="bi bi-paperclip text-secondary"
            style="font-size: 3rem;"></i>

        <h6 class="mt-3 mb-2">

            Nenhum anexo encontrado

        </h6>

        <p class="text-muted mb-0">

            Esta devolução ainda não possui arquivos anexados.

        </p>

    </div>

@else

    <div class="list-group list-group-flush">

        @foreach($arquivos as $arquivo)

            @php

                $icone = match (true) {

                    str_contains($arquivo->TipoArquivo, 'pdf') => 'bi-file-earmark-pdf text-danger',

                    str_contains($arquivo->TipoArquivo, 'image') => 'bi-image text-success',

                    str_contains($arquivo->TipoArquivo, 'excel') => 'bi-file-earmark-excel text-success',

                    str_contains($arquivo->TipoArquivo, 'spreadsheet') => 'bi-file-earmark-excel text-success',

                    str_contains($arquivo->TipoArquivo, 'word') => 'bi-file-earmark-word text-primary',

                    default => 'bi-file-earmark text-secondary',

                };

            @endphp

            <div class="list-group-item px-0">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center">

                        <div class="me-3">

                            <i
                                class="bi {{ $icone }}"
                                style="font-size:32px;">
                            </i>

                        </div>

                        <div>

                            <div class="fw-semibold">

                                {{ $arquivo->NomeOriginal }}

                            </div>

                            <div class="text-muted small">

                                {{ number_format($arquivo->TamanhoArquivo / 1024, 2, ',', '.') }} KB

                                •

                                {{ $arquivo->DataUpload?->format('d/m/Y H:i') }}

                            </div>

                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <a
                            href="{{ route('devolucoes.anexos.download', $arquivo->Id) }}"
                            class="btn btn-outline-primary btn-sm">

                            <i class="bi bi-download"></i>

                        </a>

                        <button
                            type="button"
                            class="btn btn-outline-danger btn-sm btnExcluirAnexo"
                            data-id="{{ $arquivo->Id }}"
                            data-url="{{ route('devolucoes.anexos.destroy', $arquivo->Id) }}">

                            <i class="bi bi-trash"></i>

                        </button>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@endif
