<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Proposta;
use App\Models\PropostaLinha;
use App\Models\Entidade;
use App\Models\Artigo;
use Carbon\Carbon;

class PropostaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obter clientes (entidades que têm 'cliente' no tipo)
        $clientes = Entidade::whereJsonContains('tipo', 'cliente')->take(3)->get();
        
        // Obter artigos para as linhas
        $artigos = Artigo::take(5)->get();
        
        if ($clientes->isEmpty() || $artigos->isEmpty()) {
            $this->command->warn('Não há clientes ou artigos suficientes para criar propostas de exemplo');
            return;
        }

        foreach ($clientes as $index => $cliente) {
            $dataAtual = now();
            $dataProposta = $dataAtual->subDays(rand(0, 30));
            
            // Criar proposta
            $proposta = Proposta::create([
                'numero' => "P2025/" . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'data_proposta' => $dataProposta,
                'cliente_id' => $cliente->id,
                'validade' => $dataProposta->copy()->addDays(30),
                'estado' => $index === 0 ? 'fechado' : 'rascunho',
                'observacoes' => $index === 0 ? 'Proposta aprovada pelo cliente' : 'Aguardando resposta do cliente'
            ]);

            // Adicionar linhas aleatórias
            $numLinhas = rand(2, 4);
            $artigosUsados = $artigos->random($numLinhas);
            
            foreach ($artigosUsados as $artigo) {
                PropostaLinha::create([
                    'proposta_id' => $proposta->id,
                    'artigo_id' => $artigo->id,
                    'quantidade' => rand(1, 5),
                    'preco_unitario' => $artigo->preco,
                    'desconto_percentagem' => rand(0, 15),
                    'iva_percentagem' => $artigo->iva_percentagem,
                    'observacoes' => rand(0, 1) ? 'Condições especiais aplicadas' : null
                ]);
            }
            
            // Recalcular total
            $proposta->recalcularTotal();
        }
        
        $this->command->info('Propostas de exemplo criadas com sucesso!');
    }
}
