<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDevolucaoRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'Nome' => [
                'required',
                'string',
                'max:150',
            ],

            'CPF' => [
                'required',
                'string',
                'max:20',
            ],

            'Pedido' => [
                'required',
                'string',
                'max:50',
            ],

            'Marketplace' => [
                'required',
                'string',
                'max:100',
            ],

            'NotaFiscalEntrada' => [
                'required',
                'string',
                'max:50',
            ],

            'NotaTransferencia' => [

                'nullable',
                'string',
                'max:50',

            ],

            'Tipo' => [
                'required',
                'integer',
            ],

            'Motivo' => [
                'required',
                'string',
                'max:255',
            ],

            'Observacao' => [
                'nullable',
                'string',
            ],

            'Itens' => [
                'nullable',
                'array',
            ],

            'Itens.*.Descricao' => [
                'required_with:Itens',
                'string',
                'max:255',
            ],

            'Itens.*.Quantidade' => [
                'required_with:Itens',
                'numeric',
                'min:1',
            ],

            'Itens.*.Tipo' => [
                'required_with:Itens',
                'integer',
            ],

            'arquivos' => [
                'nullable',
                'array',
            ],

            'arquivos.*' => [
                'file',
                'max:20480',
                'mimes:pdf,jpg,jpeg,png,webp,xls,xlsx,doc,docx',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'Nome.required' => 'Informe o nome.',

            'CPF.required' => 'Informe o CPF.',

            'Pedido.required' => 'Informe o pedido.',

            'NotaFiscalEntrada.required' => 'Informe a Nota Fiscal de Entrada.',

            'Tipo.required' => 'Informe o tipo da devolução.',

            'Motivo.required' => 'Informe o motivo.',

            'Itens.*.Descricao.required_with' => 'Informe a descrição do item.',

            'Itens.*.Quantidade.required_with' => 'Informe a quantidade.',

            'Itens.*.Quantidade.min' => 'A quantidade deve ser maior que zero.',

            'arquivos.*.max' => 'Cada arquivo pode ter no máximo 20 MB.',

            'arquivos.*.mimes' => 'Formato de arquivo não permitido.',

        ];
    }
}
