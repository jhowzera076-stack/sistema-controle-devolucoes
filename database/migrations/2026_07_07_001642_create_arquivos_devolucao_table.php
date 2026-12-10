<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('ArquivosDevolucao', function (Blueprint $table) {

            $table->id('Id');

            $table->foreignId('DevolucaoId')
                ->constrained(
                    table: 'Devolucoes',
                    column: 'Id'
                )
                ->cascadeOnDelete();

            $table->string('NomeArquivo', 255);

            $table->string('NomeOriginal', 255);

            $table->string('CaminhoArquivo', 500);

            $table->string('TipoArquivo', 120);

            $table->unsignedBigInteger('TamanhoArquivo')
                ->default(0);

            $table->unsignedBigInteger('UsuarioId')
                ->nullable();

            $table->dateTime('DataUpload');

            $table->index('DevolucaoId');

            $table->index('UsuarioId');

            $table->index('DataUpload');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ArquivosDevolucao');
    }
};
