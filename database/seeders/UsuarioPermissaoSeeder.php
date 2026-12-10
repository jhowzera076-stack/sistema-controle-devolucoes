<?php

namespace Database\Seeders;

use App\Models\Permissao;
use App\Models\Usuario;
use App\Models\UsuarioPermissao;
use Illuminate\Database\Seeder;

class UsuarioPermissaoSeeder extends Seeder
{

    public function run(): void
    {

        $usuario = Usuario::where(
            'Email',
            'admin@example.com'
        )->first();

        if (!$usuario) {
            return;
        }

        foreach (Permissao::all() as $permissao) {

            UsuarioPermissao::updateOrCreate(

                [

                    'UsuarioId' => $usuario->Id,

                    'PermissaoId' => $permissao->Id,

                ],

                [

                    'DataCadastro' => now(),

                ]

            );

        }
    }
}
