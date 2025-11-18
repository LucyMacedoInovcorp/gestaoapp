<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Encomenda {{ $encomenda->numero ?? 'N/A' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ENCOMENDA</h1>
        <p>Número: {{ $encomenda->numero ?? 'N/A' }}</p>
    </div>

    <div class="info">
        <p><strong>Data:</strong> {{ $encomenda->data_proposta ? \Carbon\Carbon::parse($encomenda->data_proposta)->format('d/m/Y') : 'N/A' }}</p>
        <p><strong>Cliente:</strong> {{ $encomenda->cliente->nome ?? 'N/A' }}</p>
        <p><strong>Estado:</strong> {{ $encomenda->estado ?? 'N/A' }}</p>
        <p><strong>Tipo:</strong> {{ $encomenda->tipo ?? 'N/A' }}</p>
        @if($encomenda->tipo === 'fornecedor' && $encomenda->fornecedor)
        <p><strong>Fornecedor:</strong> {{ $encomenda->fornecedor->nome }}</p>
        @endif
    </div>

    @if($encomenda->linhas && $encomenda->linhas->count() > 0)
    <table class="table">
        <thead>
            <tr>
                <th>Artigo</th>
                <th>Quantidade</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomenda->linhas as $linha)
            <tr>
                <td>{{ $linha->artigo->nome ?? 'Artigo não encontrado' }}</td>
                <td>{{ number_format($linha->quantidade, 2, ',', '.') }}</td>
                <td>€ {{ number_format($linha->preco_unitario, 2, ',', '.') }}</td>
                <td>€ {{ number_format($linha->total ?? ($linha->quantidade * $linha->preco_unitario), 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p>Nenhuma linha de encomenda encontrada.</p>
    @endif

    <div style="margin-top: 30px; text-align: right;">
        <p><strong>Total Geral: € {{ number_format($encomenda->valor_total ?? 0, 2, ',', '.') }}</strong></p>
    </div>

    <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #666;">
        <p>Documento gerado em {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>