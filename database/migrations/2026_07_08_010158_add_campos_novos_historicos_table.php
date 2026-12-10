<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('Historicos', function (Blueprint $table) {

            $table->string('Modulo', 100)
                ->after('DevolucaoId');

            $table->string('Acao', 100)
                ->after('Modulo');

            $table->string('Registro', 150)
                ->nullable()
                ->after('Evento');

        });
    }

    public function down(): void
    {
        Schema::table('Historicos', function (Blueprint $table) {

            $table->dropColumn([

                'Modulo',

                'Acao',

                'Registro',

            ]);

        });
    }
};
