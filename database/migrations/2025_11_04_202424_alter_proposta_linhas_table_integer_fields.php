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
        Schema::table('proposta_linhas', function (Blueprint $table) {
            // Alterar quantidade para integer
            $table->integer('quantidade')->default(1)->change();
            
            // Alterar desconto_percentagem para integer
            $table->integer('desconto_percentagem')->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposta_linhas', function (Blueprint $table) {
            // Reverter quantidade para decimal
            $table->decimal('quantidade', 8, 2)->default(1.00)->change();
            
            // Reverter desconto_percentagem para decimal
            $table->decimal('desconto_percentagem', 5, 2)->default(0.00)->change();
        });
    }
};
