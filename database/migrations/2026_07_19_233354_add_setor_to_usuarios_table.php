<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Usuarios', function (Blueprint $table) {

            $table->string('Setor', 30)
                ->default('SAC')
                ->after('Perfil');

        });
    }

    public function down(): void
    {
        Schema::table('Usuarios', function (Blueprint $table) {

            $table->dropColumn('Setor');

        });
    }
};
