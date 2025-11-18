<?php

use App\Http\Controllers\Api\PropostaController;
use Illuminate\Http\Request;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->boot();

// Simular uma requisição para o controlador
$controller = new PropostaController();
$request = new Request();

try {
    $response = $controller->index($request);
    $data = json_decode($response->getContent(), true);
    
    echo "=== TESTE API PROPOSTAS ===\n";
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Total propostas: " . count($data['data'] ?? []) . "\n";
    
    if (isset($data['data']) && count($data['data']) > 0) {
        $proposta = $data['data'][0];
        echo "\nPrimeira proposta:\n";
        echo "ID: " . $proposta['id'] . "\n";
        echo "Número: " . $proposta['numero'] . "\n";
        echo "Tem campo encomenda: " . (isset($proposta['encomenda']) ? 'SIM' : 'NÃO') . "\n";
        
        if (isset($proposta['encomenda'])) {
            echo "Encomenda: " . ($proposta['encomenda'] ? json_encode($proposta['encomenda']) : 'null') . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}