<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsuarioRequest extends FormRequest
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
                Rule::unique('Usuarios', 'Email'),
            ],

            'Senha' => [
                'required',
                'confirmed',
                'min:6',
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

            'Senha.required' => 'Informe a senha.',

            'Senha.confirmed' => 'A confirmação da senha não confere.',

            'Senha.min' => 'A senha deve possuir no mínimo 6 caracteres.',

            'Perfil.required' => 'Selecione o perfil.',

            'Setor.required' => 'Selecione o setor.',

        ];
    }
}
