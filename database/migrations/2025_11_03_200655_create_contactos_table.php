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
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('entidade_id')->constrained('entidades')->onDelete('cascade');
            $table->string('nome');
            $table->string('apelido');
            $table->foreignId('funcao_contacto_id')->constrained('funcoes_contacto');
            $table->string('telefone')->nullable();
            $table->string('telemovel')->nullable();
            $table->string('email')->nullable();
            $table->enum('consentimento_rgpd', ['sim', 'nao'])->default('nao');
            $table->text('observacoes')->nullable();
            $table->enum('estado', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
            
            $table->index(['entidade_id', 'estado']);
            $table->index(['nome', 'apelido']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
