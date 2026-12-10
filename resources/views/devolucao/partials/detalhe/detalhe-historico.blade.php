<strong class="secao-titulo mt-4 d-block">

    Histórico

</strong>

<div class="timeline-horizontal">

    <div class="timeline-step ativo">

        <div class="timeline-icon">

            <i class="bi bi-pencil"></i>

        </div>

        <div class="timeline-label">

            REGISTRADO

        </div>

        <div class="timeline-date">

            {{ $item->DataRegistro?->format('d/m H:i') }}

        </div>

    </div>

    <div class="timeline-step {{ $item->Status != \App\Enums\StatusDevolucao::Pendente ? 'ativo' : '' }}">

        <div class="timeline-icon">

            <i class="bi bi-box-seam"></i>

        </div>

        <div class="timeline-label">

            RECEBIDO

        </div>

        <div class="timeline-date">

            {{ $item->DataRecebido?->format('d/m H:i') ?? '--' }}

        </div>

    </div>

    <div class="timeline-step {{ $item->Status == \App\Enums\StatusDevolucao::Concluido ? 'ativo' : '' }}">

        <div class="timeline-icon">

            <i class="bi bi-check-lg"></i>

        </div>

        <div class="timeline-label">

            CONCLUÍDO

        </div>

        <div class="timeline-date">

            {{ $item->DataConcluido?->format('d/m H:i') ?? '--' }}

        </div>

    </div>

</div>
