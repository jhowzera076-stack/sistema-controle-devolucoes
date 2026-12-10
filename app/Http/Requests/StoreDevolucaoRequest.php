<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDevolucaoRequest extends FormRequest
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
                'max:150'
            ],

            'CPF' => [
                'required',
                'string',
                'max:20'
            ],

            'Pedido' => [
                'required',
                'string',
                'max:50'
            ],

            'Marketplace' => [
                'required',
                'string',
                'max:100'
            ],

            'NotaFiscalEntrada' => [
                'required',
                'string',
                'max:50'
            ],

            'Tipo' => [
                'required',
                'integer'
            ],

            'Motivo' => [
                'required',
                'string',
                'max:255'
            ],

            'Observacao' => [
                'nullable',
                'string'
            ],

            'Itens' => [
                'nullable',
                'array'
            ],

            'Itens.*.Descricao' => [
                'required_with:Itens',
                'string',
                'max:255'
            ],

            'Itens.*.Quantidade' => [
                'required_with:Itens',
                'integer',
                'min:1'
            ],

            'Itens.*.Tipo' => [
                'required_with:Itens',
                'integer'
            ],

            'arquivos' => [
                'nullable',
                'array'
            ],

            'arquivos.*' => [
                'file',
                'max:5120', // 5 MB
                'mimes:jpg,jpeg,png,pdf,xls,xlsx,doc,docx'
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'Nome.required' => 'Informe o nome do cliente.',

            'CPF.required' => 'Informe o CPF ou CNPJ.',

            'Pedido.required' => 'Informe o pedido.',

            'Marketplace.required' => 'Informe o Marketplace.',

            'NotaFiscalEntrada.required' => 'Informe a Nota Fiscal.',

            'Tipo.required' => 'Selecione o tipo da devolução.',

            'Motivo.required' => 'Selecione um motivo.',

            'Itens.*.Descricao.required_with' =>
                'Informe a descrição do item.',

            'Itens.*.Quantidade.required_with' =>
                'Informe a quantidade.',

            'Itens.*.Quantidade.min' =>
                'A quantidade deve ser maior que zero.',

        ];
    }
}
