<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Proposta {{ $proposta->numero }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #B8860B;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #B8860B;
            margin-bottom: 5px;
        }
        
        .document-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #B8860B;
            color: white;
            font-weight: bold;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total {
            font-weight: bold;
            font-size: 14px;
            color: #B8860B;
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <div class="company-name">{{ config('app.name', 'TECHHARDWARE PRO') }}</div>
        <div class="document-title">PROPOSTA COMERCIAL</div>
        <div>Nº {{ $proposta->numero }}</div>
        <div>Data: {{ $proposta->data_proposta->format('d/m/Y') }}</div>
    </div>

    <!-- Dados do Cliente -->
    @if($proposta->cliente)
    <div style="margin-bottom: 30px;">
        <h3>Cliente:</h3>
        <p><strong>{{ $proposta->cliente->nome }}</strong></p>
        @if($proposta->cliente->nif)
        <p>NIF: {{ $proposta->cliente->nif }}</p>
        @endif
        @if($proposta->cliente->morada)
        <p>{{ $proposta->cliente->morada }}</p>
        @endif
        @if($proposta->cliente->email)
        <p>Email: {{ $proposta->cliente->email }}</p>
        @endif
    </div>
    @endif

    <!-- Tabela de Produtos/Serviços -->
    <table>
        <thead>
            <tr>
                <th>Artigo</th>
                <th class="text-center">Quantidade</th>
                <th class="text-right">Preço Unit.</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposta->linhas as $linha)
            <tr>
                <td>
                    @if($linha->artigo)
                        <strong>{{ $linha->artigo->nome }}</strong>
                        @if($linha->artigo->referencia)
                        <br><small>Ref: {{ $linha->artigo->referencia }}</small>
                        @endif
                    @else
                        Artigo não encontrado
                    @endif
                    
                    @if($linha->observacoes)
                    <br><em>{{ $linha->observacoes }}</em>
                    @endif
                </td>
                <td class="text-center">{{ number_format($linha->quantidade, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($linha->preco_unitario, 2, ',', '.') }} €</td>
                <td class="text-right">{{ number_format($linha->total, 2, ',', '.') }} €</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Total -->
    <div class="total">
        <p>Total Geral: {{ number_format($proposta->valor_total, 2, ',', '.') }} €</p>
    </div>

    <!-- Observações -->
    @if($proposta->observacoes)
    <div style="margin-top: 30px;">
        <h3>Observações:</h3>
        <p>{{ $proposta->observacoes }}</p>
    </div>
    @endif

    <!-- Validade -->
    @if($proposta->validade)
    <div style="margin-top: 20px;">
        <p><strong>Válida até:</strong> {{ $proposta->validade->format('d/m/Y') }}</p>
    </div>
    @endif
</body>
</html>