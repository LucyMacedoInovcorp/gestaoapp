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
        Schema::create('encomenda_linhas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encomenda_id')->constrained('encomendas')->onDelete('cascade');
            $table->foreignId('artigo_id')->constrained('artigos')->onDelete('cascade');
            $table->foreignId('fornecedor_id')->nullable()->constrained('entidades')->onDelete('cascade');
            $table->decimal('quantidade', 8, 2)->default(1.00);
            $table->decimal('preco_unitario', 10, 2);
            $table->decimal('desconto_percentagem', 5, 2)->default(0.00);
            $table->decimal('desconto_valor', 10, 2)->default(0.00);
            $table->decimal('subtotal', 10, 2);
            $table->decimal('iva_percentagem', 5, 2);
            $table->decimal('iva_valor', 10, 2);
            $table->decimal('total', 10, 2);
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            // Índices
            $table->index(['encomenda_id', 'artigo_id']);
            $table->index(['fornecedor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encomenda_linhas');
    }
};
