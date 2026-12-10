<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('ItensDevolucao', function (Blueprint $table) {

            $table->id('Id');

            $table->foreignId('DevolucaoId')
                ->constrained(
                    table: 'Devolucoes',
                    column: 'Id'
                )
                ->cascadeOnDelete();

            $table->string('Descricao', 255);

            $table->unsignedInteger('Quantidade')
                ->default(1);

            $table->unsignedTinyInteger('Tipo')
                ->default(0);

            $table->index('DevolucaoId');

            $table->index('Tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ItensDevolucao');
    }
};
