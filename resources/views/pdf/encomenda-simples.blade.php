<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Encomenda {{ $encomenda->numero }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        
        .header {
            border-bottom: 2px solid #D4AF37;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .logo {
            background: #D4AF37;
            color: white;
            padding: 10px 20px;
            font-size: 20px;
            font-weight: bold;
            display: inline-block;
        }
        
        .document-title {
            float: right;
            font-size: 24px;
            font-weight: bold;
            color: #D4AF37;
        }
        
        .clear {
            clear: both;
        }
        
        .info-section {
            margin: 20px 0;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 15px;
            background: #f9f9f9;
            margin-bottom: 20px;
        }
        
        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .services-table th,
        .services-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .services-table th {
            background: #f5f5f5;
            font-weight: bold;
        }
        
        .totals-table {
            width: 300px;
            float: right;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .totals-table td {
            border: 1px solid #ddd;
            padding: 8px;
            background: #f9f9f9;
        }
        
        .total-final {
            background: #D4AF37;
            color: white;
            font-weight: bold;
        }
        
        .footer {
            clear: both;
            margin-top: 50px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">GAP</div>
        <div class="document-title">ENCOMENDA</div>
        <div class="clear"></div>
        <p><strong>{{ $encomenda->numero }}</strong></p>
    </div>

    <div class="info-section">
        <div class="info-box">
            <h3>
                @if($encomenda->tipo === 'fornecedor')
                    Fornecedor
                @else
                    Cliente
                @endif
            </h3>
            @if($encomenda->tipo === 'fornecedor' && $encomenda->fornecedor)
                <p><strong>{{ $encomenda->fornecedor->nome }}</strong></p>
                @if($encomenda->fornecedor->email)
                    <p>{{ $encomenda->fornecedor->email }}</p>
                @endif
            @elseif($encomenda->cliente)
                <p><strong>{{ $encomenda->cliente->nome }}</strong></p>
                @if($encomenda->cliente->email)
                    <p>{{ $encomenda->cliente->email }}</p>
                @endif
            @else
                <p>Não definido</p>
            @endif
            
            <p><strong>Estado:</strong> {{ $encomenda->estado }}</p>
            <p><strong>Tipo:</strong> {{ ucfirst($encomenda->tipo) }}</p>
        </div>
    </div>

    <table class="services-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Artigo</th>
                <th>Qtd.</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomenda->linhas as $index => $linha)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $linha->artigo->nome ?? 'Artigo' }}</td>
                <td>{{ number_format($linha->quantidade, 0) }}</td>
                <td>€{{ number_format($linha->preco_unitario, 2, ',', '.') }}</td>
                <td>€{{ number_format($linha->total, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td><strong>Subtotal</strong></td>
            <td>€{{ number_format($subtotal, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>IVA ({{ $iva }}%)</strong></td>
            <td>€{{ number_format($valorIva, 2, ',', '.') }}</td>
        </tr>
        <tr class="total-final">
            <td><strong>Total</strong></td>
            <td><strong>€{{ number_format($totalComIva, 2, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div class="footer">
        <p><strong>TechHardware Pro</strong></p>
        <p>Este documento não serve de fatura</p>
        <p>Data: {{ $dataEmissao }}</p>
    </div>
</body>
</html>