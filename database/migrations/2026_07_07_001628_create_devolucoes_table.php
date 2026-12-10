<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Devolucoes', function (Blueprint $table) {

            $table->id('Id');

            $table->dateTime('DataRegistro');

            $table->dateTime('DataRecebido')
                ->nullable();

            $table->dateTime('DataConcluido')
                ->nullable();

            $table->string('Nome', 150);

            $table->string('CPF', 14);

            $table->string('Pedido', 100);

            $table->string('Marketplace', 80)
                ->nullable();

            $table->string('CodigoEcommerce', 100)
                ->nullable();

            $table->string('NotaFiscalEntrada', 50)
                ->nullable();

            $table->string('NotaFiscalSaida', 50)
                ->nullable();

            $table->string('NotaFiscalTroca', 50)
                ->nullable();

            $table->string('NotaTransferencia', 50)
                ->nullable();

            $table->unsignedTinyInteger('Status')
                ->default(0);

            $table->unsignedTinyInteger('Tipo')
                ->default(0);

            $table->string('Motivo', 255);

            $table->text('Observacao')
                ->nullable();

            $table->boolean('Ativo')
                ->default(true);

            $table->unsignedInteger('Quantidade')
                ->default(0);

            $table->unsignedInteger('QtdParcial')
                ->default(0);

            $table->unsignedInteger('QtdDevolvida')
                ->default(0);

            $table->unsignedInteger('QtdEnviada')
                ->default(0);

            $table->decimal('ScoreRisco', 5, 2)
                ->default(0);

            $table->string('NivelRisco', 20)
                ->default('Baixo');

            $table->boolean('FraudeConfirmada')
                ->default(false);

            $table->decimal('ProbabilidadeFraude', 5, 2)
                ->default(0);

            $table->boolean('AprovadaAutomaticamente')
                ->default(false);

            $table->index('Status');

            $table->index('CPF');

            $table->index('Pedido');

            $table->index('Marketplace');

            $table->index('DataRegistro');

            $table->index('NotaTransferencia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Devolucoes');
    }
};
