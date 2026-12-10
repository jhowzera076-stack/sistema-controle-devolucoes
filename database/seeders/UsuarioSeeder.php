<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{

    public function run(): void
    {
        Usuario::updateOrCreate(

            [
                'Email' => 'admin@example.com',
            ],

            [

                'Nome' => 'Administrador',

                'SenhaHash' => Hash::make(env('DEMO_USER_PASSWORD', 'demo12345')),

                'Perfil' => 'Administrador',

                'Ativo' => true,

                'UltimoLogin' => null,

                'DataCadastro' => now(),

            ]

        );
    }
}
