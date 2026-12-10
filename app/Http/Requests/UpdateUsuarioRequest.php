<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioRequest extends FormRequest
{
    /**
     * Determina se o usuário pode realizar esta ação.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Regras de validação.
     */
    public function rules(): array
    {
        return [

            'Nome' => [
                'required',
                'string',
                'max:150',
            ],

            'Email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('Usuarios', 'Email')
                    ->ignore($this->usuario->Id, 'Id'),
            ],

            'Perfil' => [
                'required',
                Rule::in([
                    'Administrador',
                    'Usuario',
                ]),
            ],

            'Setor' => [
                'required',
                Rule::in([
                    'SAC',
                    'OPERACIONAL',
                    'FISCAL',
                    'ADMINISTRADOR',
                ]),
            ],

            'Ativo' => [
                'required',
                'boolean',
            ],

        ];
    }

    /**
     * Mensagens personalizadas.
     */
    public function messages(): array
    {
        return [

            'Nome.required' => 'Informe o nome.',

            'Email.required' => 'Informe o e-mail.',

            'Email.email' => 'Informe um e-mail válido.',

            'Email.unique' => 'Este e-mail já está cadastrado.',

            'Perfil.required' => 'Selecione o perfil.',

            'Setor.required' => 'Selecione o setor.',

            'Ativo.required' => 'Informe o status do usuário.',

        ];
    }
}
