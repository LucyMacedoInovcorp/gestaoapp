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
        Schema::table('artigos', function (Blueprint $table) {
            // Campos específicos para hardware tecnológico
            $table->string('marca')->nullable()->after('nome'); // Dell, HP, AMD, Intel, etc.
            $table->string('modelo')->nullable()->after('marca'); // Inspiron 15, RTX 4060, etc.
            $table->string('tipo_hardware')->nullable()->after('modelo'); // CPU, GPU, RAM, SSD, Monitor, etc.
            $table->text('especificacoes_tecnicas')->nullable()->after('descricao'); // DDR4-3200, 1TB NVMe, etc.
            $table->string('compatibilidade')->nullable()->after('especificacoes_tecnicas'); // Socket AM4, PCIe 4.0, etc.
            $table->integer('garantia_meses')->default(24)->after('compatibilidade'); // Garantia em meses
            $table->boolean('disponivel_stock')->default(true)->after('garantia_meses');
            $table->integer('stock_minimo')->default(5)->after('disponivel_stock');
            $table->decimal('peso_kg', 8, 3)->nullable()->after('stock_minimo'); // Peso em kg
            $table->json('caracteristicas_extras')->nullable()->after('peso_kg'); // JSON para specs adicionais
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artigos', function (Blueprint $table) {
            $table->dropColumn([
                'marca',
                'modelo', 
                'tipo_hardware',
                'especificacoes_tecnicas',
                'compatibilidade',
                'garantia_meses',
                'disponivel_stock',
                'stock_minimo',
                'peso_kg',
                'caracteristicas_extras'
            ]);
        });
    }
};
