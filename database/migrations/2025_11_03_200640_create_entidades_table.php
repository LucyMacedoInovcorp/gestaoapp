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
        Schema::create('entidades', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->json('tipo'); // ['cliente', 'fornecedor']
            $table->string('nif')->unique();
            $table->string('nome');
            $table->text('morada');
            $table->string('codigo_postal');
            $table->string('localidade');
            $table->foreignId('pais_id')->default(1); // Portugal por defeito
            $table->string('telefone')->nullable();
            $table->string('telemovel')->nullable();
            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->enum('consentimento_rgpd', ['sim', 'nao'])->default('nao');
            $table->text('observacoes')->nullable();
            $table->enum('estado', ['ativo', 'inativo', 'suspenso'])->default('ativo');
            $table->timestamps();
            
            // Índice apenas no estado (tipo é JSON não pode ter índice direto)
            $table->index('estado');
            $table->index('nif');
            $table->index('nome');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entidades');
    }
};
