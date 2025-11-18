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
        Schema::create('paises', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('codigo_iso2', 2)->unique(); // PT, ES, FR, etc.
            $table->string('codigo_iso3', 3)->unique(); // PRT, ESP, FRA, etc.
            $table->string('codigo_numerico', 3)->nullable(); // 620, 724, 250, etc.
            $table->string('continente', 50)->nullable();
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0); // Para ordenação personalizada
            $table->timestamps();
            
            // Índices para performance
            $table->index('ativo');
            $table->index('continente');
            $table->index('ordem');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paises');
    }
};
