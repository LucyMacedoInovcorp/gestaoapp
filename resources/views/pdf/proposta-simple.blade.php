<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Proposta {{ $proposta->numero }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
    </style>
</head>
<body>
    <h1>Proposta {{ $proposta->numero }}</h1>
    
    <p><strong>Data:</strong> {{ $proposta->data_proposta->format('d/m/Y') }}</p>
    <p><strong>Cliente:</strong> {{ $proposta->cliente ? $proposta->cliente->nome : 'Cliente não encontrado' }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($proposta->estado) }}</p>
    <p><strong>Valor Total:</strong> € {{ number_format($proposta->valor_total, 2, ',', '.') }}</p>
    
    @if($proposta->linhas && $proposta->linhas->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Artigo</th>
                <th>Quantidade</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposta->linhas as $linha)
            <tr>
                <td>{{ $linha->artigo ? $linha->artigo->nome : 'Artigo não encontrado' }}</td>
                <td>{{ $linha->quantidade }}</td>
                <td>€ {{ number_format($linha->preco_unitario, 2, ',', '.') }}</td>
                <td>€ {{ number_format($linha->valor_total, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Nenhuma linha de artigo encontrada.</p>
    @endif
    
    @if($proposta->observacoes)
    <p><strong>Observações:</strong> {{ $proposta->observacoes }}</p>
    @endif
</body>
</html>