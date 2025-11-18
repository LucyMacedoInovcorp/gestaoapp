<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\Proposta;

$propostas = Proposta::with('encomenda')->get();

echo "=== DEBUG PROPOSTAS E ENCOMENDAS ===\n";

foreach ($propostas as $proposta) {
    echo "Proposta ID: {$proposta->id}\n";
    echo "Número: {$proposta->numero}\n";
    echo "Tem encomenda: " . ($proposta->encomenda ? 'SIM (ID: ' . $proposta->encomenda->id . ')' : 'NÃO') . "\n";
    echo "Estado: {$proposta->estado}\n";
    echo "---\n";
}