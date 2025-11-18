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
        Schema::create('artigos', function (Blueprint $table) {
            $table->id();
            $table->string('referencia')->unique()->comment('Referência única do artigo');
            $table->string('nome')->comment('Nome do artigo');
            $table->text('descricao')->nullable()->comment('Descrição detalhada do artigo');
            $table->decimal('preco', 10, 2)->comment('Preço do artigo');
            $table->decimal('iva_percentagem', 5, 2)->comment('Taxa de IVA em percentagem (ex: 23.00)');
            $table->string('foto_path')->nullable()->comment('Caminho da foto do artigo');
            $table->text('observacoes')->nullable()->comment('Observações adicionais');
            $table->enum('estado', ['ativo', 'inativo'])->default('ativo')->comment('Estado do artigo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artigos');
    }
};
