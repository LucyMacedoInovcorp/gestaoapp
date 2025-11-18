<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telemovel')->nullable();
            $table->foreignId('grupo_permissoes_id')->nullable()->constrained('grupos_permissoes');
            $table->enum('estado', ['ativo', 'inativo'])->default('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['grupo_permissoes_id']);
            $table->dropColumn(['telemovel', 'grupo_permissoes_id', 'estado']);
        });
    }
};
