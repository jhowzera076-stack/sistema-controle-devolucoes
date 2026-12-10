<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-white">

        <h5 class="mb-0">

            <i class="bi bi-person-vcard me-2"></i>

            Dados da Devolução

        </h5>

    </div>

    <div class="card-body">

        <div class="row g-3">

<div class="col-md-6">

    <x-ui.form-group
        name="Nome"
        label="Nome"
        :required="true">

        <input
            type="text"
            id="Nome"
            name="Nome"
            class="form-control @error('Nome') is-invalid @enderror"
            value="{{ old('Nome', $devolucao->Nome ?? '') }}"
            placeholder="Digite o nome do cliente">

    </x-ui.form-group>

</div>

<div class="col-md-6">

    <x-ui.form-group
        name="CPF"
        label="CPF / CNPJ"
        :required="true">

        <input
            type="text"
            id="CPF"
            name="CPF"
            class="form-control cpf-mask @error('CPF') is-invalid @enderror"
            value="{{ old('CPF', $devolucao->CPF ?? '') }}"
            placeholder="Digite o CPF ou CNPJ"
            maxlength="18"
            autocomplete="off">

    </x-ui.form-group>

</div>

<div class="col-md-4">

    <x-ui.form-group
        name="Pedido"
        label="Pedido / Protheus"
        :required="true">

        <input
            type="text"
            id="Pedido"
            name="Pedido"
            class="form-control @error('Pedido') is-invalid @enderror"
            value="{{ old('Pedido', $devolucao->Pedido ?? '') }}">

    </x-ui.form-group>

</div>

<div class="col-md-4">

    <x-ui.form-group
        name="Marketplace"
        label="Marketplace"
        :required="true">

        <input
            type="text"
            id="Marketplace"
            name="Marketplace"
            class="form-control @error('Marketplace') is-invalid @enderror"
            value="{{ old('Marketplace', $devolucao->Marketplace ?? '') }}"
            placeholder="Ex.: Mercado Livre">

    </x-ui.form-group>

</div>

<div class="col-md-4">

    <x-ui.form-group
        name="NotaFiscalEntrada"
        label="Nota Fiscal Entrada"
        :required="true">

        <input
            type="text"
            id="NotaFiscalEntrada"
            name="NotaFiscalEntrada"
            class="form-control @error('NotaFiscalEntrada') is-invalid @enderror"
            value="{{ old('NotaFiscalEntrada', $devolucao->NotaFiscalEntrada ?? '') }}">

    </x-ui.form-group>

</div>

            <div class="col-md-4">

                <label class="form-label">

                    Tipo

                </label>

                <select
                    name="Tipo"
                    id="tipoSelect"
                    class="form-select">

                    <option value="0" @selected(old('Tipo', $devolucao->Tipo ?? 0) == 0)>

                        Devolução

                    </option>

                    <option value="1" @selected(old('Tipo', $devolucao->Tipo ?? 0) == 1)>

                        Troca

                    </option>

                    <option value="2" @selected(old('Tipo', $devolucao->Tipo ?? 0) == 2)>

                        Reenvio

                    </option>

                </select>

            </div>

            @if(isset($devolucao))

            <div class="col-md-4">

                <label class="form-label">

                    Nota de Transferência

                </label>

                <input
                    type="text"
                    name="NotaTransferencia"
                    class="form-control @error('NotaTransferencia') is-invalid @enderror"
                    value="{{ old('NotaTransferencia', $devolucao->NotaTransferencia ?? '') }}"
                    placeholder="Informe a Nota de Transferência">

                @error('NotaTransferencia')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            @endif

        </div>

        <hr class="my-4">

        <div class="row">

            <div class="col-12">

                <label class="form-label">

                    Observação

                </label>

                <textarea
                    name="Observacao"
                    rows="4"
                    class="form-control"
                    placeholder="Informações adicionais sobre esta devolução...">{{ old('Observacao', $devolucao->Observacao ?? '') }}</textarea>

            </div>

        </div>

    </div>

</div>
