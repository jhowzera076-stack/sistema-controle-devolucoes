<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Usuarios', function (Blueprint $table) {

            $table->id('Id');

            $table->string('Nome', 150);

            $table->string('Email', 150)
                ->unique();

            $table->string('SenhaHash', 255);

            $table->string('Perfil', 60)
                ->default('Operador');

            $table->boolean('Ativo')
                ->default(true);

            $table->dateTime('UltimoLogin')
                ->nullable();

            $table->dateTime('DataCadastro');

            $table->index('Email');

            $table->index('Perfil');

            $table->index('Ativo');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Usuarios');
    }
};
