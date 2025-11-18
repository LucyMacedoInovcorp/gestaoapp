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
        // Verificar se a tabela já existe e apagá-la se necessário
        Schema::dropIfExists('faturas_fornecedor');
        
        Schema::create('faturas_fornecedor', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->date('data_fatura');
            $table->date('data_vencimento');
            $table->foreignId('fornecedor_id')->constrained('entidades')->onDelete('cascade');
            $table->foreignId('encomenda_fornecedor_id')->nullable()->constrained('encomendas')->onDelete('set null');
            $table->decimal('valor_total', 10, 2);
            $table->string('documento_path')->nullable();
            $table->string('documento_nome')->nullable();
            $table->string('comprovativo_path')->nullable();
            $table->string('comprovativo_nome')->nullable();
            $table->enum('estado', ['pendente_pagamento', 'paga'])->default('pendente_pagamento');
            $table->timestamp('data_pagamento')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index(['estado', 'data_vencimento']);
            $table->index(['fornecedor_id', 'data_fatura']);
            $table->index(['encomenda_fornecedor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faturas_fornecedor');
    }
};
