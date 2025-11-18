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
        Schema::create('encomendas', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->date('data_proposta');
            $table->foreignId('cliente_id')->constrained('entidades')->onDelete('cascade');
            $table->date('validade')->nullable();
            $table->decimal('valor_total', 10, 2)->default(0.00);
            $table->enum('estado', ['rascunho', 'fechado'])->default('rascunho');
            $table->text('observacoes')->nullable();
            $table->foreignId('proposta_id')->nullable()->constrained('propostas')->onDelete('set null');
            $table->enum('tipo', ['normal', 'fornecedor'])->default('normal');
            $table->foreignId('fornecedor_id')->nullable()->constrained('entidades')->onDelete('cascade');
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index(['estado', 'data_proposta']);
            $table->index(['cliente_id', 'data_proposta']);
            $table->index(['tipo', 'estado']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encomendas');
    }
};
