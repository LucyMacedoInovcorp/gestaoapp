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
        Schema::create('atividades_calendario', function (Blueprint $table) {
            $table->id();
            $table->date('data');
            $table->time('hora');
            $table->integer('duracao')->comment('Duração em minutos');
            $table->boolean('partilha')->default(false);
            $table->text('conhecimento')->nullable();
            $table->foreignId('entidade_id')->nullable()->constrained('entidades')->onDelete('set null');
            $table->foreignId('calendario_tipo_id')->constrained('calendario_tipos')->onDelete('cascade');
            $table->foreignId('calendario_acao_id')->constrained('calendario_acoes')->onDelete('cascade');
            $table->text('descricao');
            $table->enum('estado', ['agendado', 'em_progresso', 'concluido', 'cancelado'])->default('agendado');
            $table->foreignId('utilizador_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index(['data', 'utilizador_id']);
            $table->index(['entidade_id', 'data']);
            $table->index('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atividades_calendario');
    }
};
