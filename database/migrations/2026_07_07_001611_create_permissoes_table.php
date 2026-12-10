<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Permissoes', function (Blueprint $table) {

            $table->id('Id');

            $table->string('Nome', 100)
                ->unique();

            $table->string('Descricao', 255)
                ->nullable();

            $table->boolean('Ativo')
                ->default(true);

            $table->dateTime('DataCadastro');

            $table->index('Nome');

            $table->index('Ativo');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Permissoes');
    }
};
