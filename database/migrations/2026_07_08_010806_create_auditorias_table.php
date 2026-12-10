<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Auditorias', function (Blueprint $table) {

            $table->id('Id');

            $table->string('Modulo', 80);

            $table->string('Acao', 80);

            $table->string('Evento', 150);

            $table->string('Registro', 150)
                ->nullable();

            $table->text('Observacao')
                ->nullable();

            $table->unsignedBigInteger('UsuarioId')
                ->nullable();

            $table->string('NomeUsuario',150)
                ->nullable();

            $table->string('IP',45)
                ->nullable();

            $table->string('Navegador',255)
                ->nullable();

            $table->dateTime('DataRegistro');

            $table->index('Modulo');

            $table->index('Acao');

            $table->index('UsuarioId');

            $table->index('DataRegistro');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Auditorias');
    }
};
