<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Historicos', function (Blueprint $table) {

            $table->id('Id');

            $table->foreignId('DevolucaoId')
                ->constrained(
                    table: 'Devolucoes',
                    column: 'Id'
                )
                ->cascadeOnDelete();

            $table->string('Evento', 100);

            $table->unsignedTinyInteger('Status');

            $table->text('Observacao')
                ->nullable();

            $table->unsignedBigInteger('UsuarioId')
                ->nullable();

            $table->string('NomeUsuario', 150)
                ->nullable();

            $table->dateTime('DataRegistro');

            $table->string('IP', 45)
                ->nullable();

            $table->string('Navegador', 255)
                ->nullable();

            $table->index('DevolucaoId');

            $table->index('Status');

            $table->index('UsuarioId');

            $table->index('DataRegistro');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Historicos');
    }
};
