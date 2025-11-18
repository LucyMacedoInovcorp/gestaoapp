<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Encomenda</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .info { margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Encomenda: {{ isset($encomenda->numero) ? $encomenda->numero : 'N/A' }}</h1>
    </div>
    
    <div class="info">
        <strong>ID:</strong> {{ isset($encomenda->id) ? $encomenda->id : 'N/A' }}
    </div>
    
    <div class="info">
        <strong>Cliente:</strong> 
        {{ isset($encomenda->cliente->nome) ? $encomenda->cliente->nome : 'N/A' }}
    </div>
    
    <div class="info">
        <strong>Data:</strong> {{ date('d/m/Y') }}
    </div>
    
    <div class="info">
        <strong>Total:</strong> 
        {{ isset($encomenda->valor_total) ? number_format($encomenda->valor_total, 2, ',', '.') . ' €' : 'N/A' }}
    </div>
    
    @if(isset($encomenda->linhas) && $encomenda->linhas->count() > 0)
    <h3>Linhas da Encomenda:</h3>
    @foreach($encomenda->linhas as $linha)
        <div class="info">
            - {{ isset($linha->artigo->nome) ? $linha->artigo->nome : 'Artigo N/A' }} 
            (Qtd: {{ isset($linha->quantidade) ? $linha->quantidade : 0 }})
        </div>
    @endforeach
    @else
    <p>Nenhuma linha encontrada.</p>
    @endif
</body>
</html>