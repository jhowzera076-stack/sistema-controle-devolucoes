<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('UsuarioPermissoes', function (Blueprint $table) {

            $table->id('Id');

            $table->foreignId('UsuarioId')
                ->constrained(
                    table: 'Usuarios',
                    column: 'Id'
                )
                ->cascadeOnDelete();

            $table->foreignId('PermissaoId')
                ->constrained(
                    table: 'Permissoes',
                    column: 'Id'
                )
                ->cascadeOnDelete();

            $table->dateTime('DataCadastro');

            $table->index('UsuarioId');

            $table->index('PermissaoId');

            $table->unique([
                'UsuarioId',
                'PermissaoId'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('UsuarioPermissoes');
    }
};
