<strong class="secao-titulo mt-4 d-block">

    Itens

</strong>

@foreach($item->itens as $i)

    @php

        $ehDevolvido =
            $i->Tipo == \App\Enums\TipoItem::Receber;

    @endphp

    <div class="item-card-status {{ $ehDevolvido ? 'devolvido' : 'enviado' }}">

        <div class="item-status-lateral">

            <div class="item-status-icon">

                {{ $ehDevolvido ? '↩' : '↪' }}

            </div>

        </div>

        <div class="item-status-content">

            <div class="item-status-topo">

                <span class="item-status-badge">

                    {{ $ehDevolvido ? 'ITEM RECEBIDO' : 'ITEM ENVIADO' }}

                </span>

                <span class="item-status-qtd">

                    {{ $i->Quantidade }} X

                </span>

            </div>

            <div class="item-status-codigo">

                {{ $i->Descricao }}

            </div>

            <div class="item-status-desc">

                {{ $ehDevolvido
                    ? 'Produto recebido do cliente'
                    : 'Produto enviado para troca/reenvio'
                }}

            </div>

        </div>

    </div>

@endforeach
