<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Proposta;

try {
    echo "Verificando proposta ID 8...\n";
    
    $proposta = Proposta::find(8);
    
    if (!$proposta) {
        echo "❌ Proposta ID 8 não encontrada\n";
        exit;
    }
    
    echo "✅ Proposta encontrada:\n";
    echo "ID: " . $proposta->id . "\n";
    echo "Número: " . ($proposta->numero ?? 'NULL') . "\n";
    echo "Data Proposta: " . ($proposta->data_proposta ?? 'NULL') . "\n";
    echo "Valor Total: " . ($proposta->valor_total ?? 'NULL') . "\n";
    echo "Cliente ID: " . ($proposta->cliente_id ?? 'NULL') . "\n";
    
    // Tentar carregar cliente
    echo "\nVerificando cliente...\n";
    try {
        $proposta->load('cliente');
        if ($proposta->cliente) {
            echo "✅ Cliente: " . $proposta->cliente->nome . "\n";
        } else {
            echo "⚠️ Cliente não encontrado\n";
        }
    } catch (Exception $e) {
        echo "❌ Erro ao carregar cliente: " . $e->getMessage() . "\n";
    }
    
    // Tentar carregar linhas
    echo "\nVerificando linhas...\n";
    try {
        $proposta->load('linhas.artigo');
        echo "✅ Linhas carregadas: " . $proposta->linhas->count() . "\n";
        
        foreach ($proposta->linhas as $index => $linha) {
            echo "Linha " . ($index + 1) . ":\n";
            echo "  - Quantidade: " . ($linha->quantidade ?? 'NULL') . "\n";
            echo "  - Total: " . ($linha->total ?? 'NULL') . "\n";
            
            if ($linha->artigo) {
                echo "  - Artigo: " . $linha->artigo->nome . "\n";
            } else {
                echo "  - Artigo: Não encontrado\n";
            }
        }
    } catch (Exception $e) {
        echo "❌ Erro ao carregar linhas: " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erro geral: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
}