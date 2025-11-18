<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encomenda {{ $encomenda->numero }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #059669;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #059669;
            margin-bottom: 5px;
        }
        
        .document-title {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0 10px 0;
        }
        
        .document-number {
            font-size: 16px;
            color: #666;
        }
        
        .info-section {
            width: 100%;
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .info-left, .info-right {
            float: left;
            width: 48%;
            padding: 10px;
        }
        
        .info-left {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        
        .info-right {
            background-color: #fff;
            border: 1px solid #bbf7d0;
        }
        
        .info-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            color: #059669;
        }
        
        .info-item {
            margin-bottom: 5px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th {
            background-color: #059669;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        
        .table td {
            padding: 8px 10px;
            border-bottom: 1px solid #bbf7d0;
        }
        
        .table tbody tr:nth-child(even) {
            background-color: #f0fdf4;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals {
            margin-top: 20px;
            width: 100%;
        }
        
        .totals-spacer {
            float: left;
            width: 60%;
        }
        
        .totals-content {
            float: right;
            width: 38%;
        }
        
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        
        .total-line {
            width: 100%;
            margin-bottom: 5px;
            overflow: hidden;
        }
        
        .total-label {
            float: left;
            text-align: right;
            padding-right: 10px;
            font-weight: bold;
            width: 60%;
        }
        
        .total-value {
            float: right;
            text-align: right;
            width: 38%;
        }
        
        .total-final {
            border-top: 2px solid #059669;
            padding-top: 5px;
            font-size: 16px;
            font-weight: bold;
            color: #059669;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #bbf7d0;
            font-size: 10px;
            color: #666;
        }
        
        .observations {
            margin-top: 20px;
            padding: 15px;
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        
        .observations-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #059669;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <div class="company-name">{{ config('app.name', 'Empresa') }}</div>
        <div class="document-title">
            @if($encomenda->tipo === 'fornecedor')
                ENCOMENDA - FORNECEDOR
            @else
                ENCOMENDA
            @endif
        </div>
        <div class="document-number">Nº {{ $encomenda->numero }}</div>
    </div>
    
    <!-- Informações da Encomenda e Cliente -->
    <div class="info-section clearfix">
        <div class="info-left">
            <div class="info-title">DADOS DA ENCOMENDA</div>
            <div class="info-item"><strong>Número:</strong> {{ $encomenda->numero }}</div>
            <div class="info-item"><strong>Data:</strong> {{ \Carbon\Carbon::parse($encomenda->data_proposta)->format('d/m/Y') }}</div>
            @if($encomenda->validade)
            <div class="info-item"><strong>Validade:</strong> {{ \Carbon\Carbon::parse($encomenda->validade)->format('d/m/Y') }}</div>
            @endif
            <div class="info-item"><strong>Estado:</strong> 
                @if($encomenda->estado === 'rascunho')
                    Rascunho
                @else
                    Fechado
                @endif
            </div>
            <div class="info-item"><strong>Tipo:</strong> 
                @if($encomenda->tipo === 'fornecedor')
                    Encomenda Fornecedor
                @else
                    Encomenda Normal
                @endif
            </div>
            @if($encomenda->proposta)
            <div class="info-item"><strong>Proposta Origin:</strong> {{ $encomenda->proposta->numero }}</div>
            @endif
        </div>
        
        <div class="info-right">
            @if($encomenda->tipo === 'fornecedor' && $encomenda->fornecedor)
            <div class="info-title">DADOS DO FORNECEDOR</div>
            <div class="info-item"><strong>Nome:</strong> {{ $encomenda->fornecedor->nome }}</div>
            @if($encomenda->fornecedor->nif)
            <div class="info-item"><strong>NIF:</strong> {{ $encomenda->fornecedor->nif }}</div>
            @endif
            @if($encomenda->fornecedor->morada)
            <div class="info-item"><strong>Morada:</strong> {{ $encomenda->fornecedor->morada }}</div>
            @endif
            @if($encomenda->fornecedor->codigo_postal)
            <div class="info-item"><strong>Código Postal:</strong> {{ $encomenda->fornecedor->codigo_postal }}</div>
            @endif
            @if($encomenda->fornecedor->email)
            <div class="info-item"><strong>Email:</strong> {{ $encomenda->fornecedor->email }}</div>
            @endif
            @if($encomenda->fornecedor->telefone)
            <div class="info-item"><strong>Telefone:</strong> {{ $encomenda->fornecedor->telefone }}</div>
            @endif
            @else
            <div class="info-title">DADOS DO CLIENTE</div>
            @if($encomenda->cliente)
            <div class="info-item"><strong>Nome:</strong> {{ $encomenda->cliente->nome }}</div>
            @if($encomenda->cliente->nif)
            <div class="info-item"><strong>NIF:</strong> {{ $encomenda->cliente->nif }}</div>
            @endif
            @if($encomenda->cliente->morada)
            <div class="info-item"><strong>Morada:</strong> {{ $encomenda->cliente->morada }}</div>
            @endif
            @if($encomenda->cliente->codigo_postal)
            <div class="info-item"><strong>Código Postal:</strong> {{ $encomenda->cliente->codigo_postal }}</div>
            @endif
            @if($encomenda->cliente->email)
            <div class="info-item"><strong>Email:</strong> {{ $encomenda->cliente->email }}</div>
            @endif
            @if($encomenda->cliente->telefone)
            <div class="info-item"><strong>Telefone:</strong> {{ $encomenda->cliente->telefone }}</div>
            @endif
            @endif
            @endif
        </div>
    </div>
    
    <!-- Tabela de Artigos -->
    <table class="table">
        <thead>
            <tr>
                <th>Artigo</th>
                @if($encomenda->tipo === 'normal')
                <th>Fornecedor</th>
                @endif
                <th class="text-center">Qtd</th>
                <th class="text-right">Preço Unit.</th>
                <th class="text-right">Desc. %</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">IVA</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomenda->linhas as $linha)
            <tr>
                <td>
                    @if($linha->artigo)
                    <strong>{{ $linha->artigo->referencia }}</strong><br>
                    {{ $linha->artigo->nome }}
                    @else
                    Artigo não encontrado
                    @endif
                    @if($linha->observacoes)
                    <br><em>{{ $linha->observacoes }}</em>
                    @endif
                </td>
                @if($encomenda->tipo === 'normal')
                <td>
                    @if($linha->fornecedor)
                        {{ $linha->fornecedor->nome }}
                    @else
                        Não definido
                    @endif
                </td>
                @endif
                <td class="text-center">{{ number_format($linha->quantidade, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->preco_unitario, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($linha->desconto_percentagem ?? 0, 1) }}%</td>
                <td class="text-right">€ {{ number_format($linha->subtotal - $linha->desconto_valor, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->iva_valor, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->total, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Totais -->
    <div class="totals clearfix">
        <div class="totals-spacer"></div>
        <div class="totals-content">
            @php
                $subtotal = $encomenda->linhas->sum('subtotal');
                $desconto = $encomenda->linhas->sum('desconto_valor');
                $subtotal_com_desconto = $encomenda->linhas->sum(function($linha) {
                    return $linha->subtotal - $linha->desconto_valor;
                });
                $iva = $encomenda->linhas->sum('iva_valor');
                $total = $encomenda->valor_total;
            @endphp
            
            <div class="total-line clearfix">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">€ {{ number_format($subtotal, 2, ',', '.') }}</div>
            </div>
            
            @if($desconto > 0)
            <div class="total-line clearfix">
                <div class="total-label">Desconto:</div>
                <div class="total-value">- € {{ number_format($desconto, 2, ',', '.') }}</div>
            </div>
            
            <div class="total-line clearfix">
                <div class="total-label">Subtotal c/ Desconto:</div>
                <div class="total-value">€ {{ number_format($subtotal_com_desconto, 2, ',', '.') }}</div>
            </div>
            @endif
            
            <div class="total-line clearfix">
                <div class="total-label">IVA:</div>
                <div class="total-value">€ {{ number_format($iva, 2, ',', '.') }}</div>
            </div>
            
            <div class="total-line total-final clearfix">
                <div class="total-label">TOTAL GERAL:</div>
                <div class="total-value">€ {{ number_format($total, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
    
    <!-- Observações -->
    @if($encomenda->observacoes)
    <div class="observations">
        <div class="observations-title">OBSERVAÇÕES</div>
        <div>{{ $encomenda->observacoes }}</div>
    </div>
    @endif
    
    <!-- Rodapé -->
    <div class="footer">
        <div class="text-center">
            @if($encomenda->validade)
            <p>Esta encomenda é válida até {{ \Carbon\Carbon::parse($encomenda->validade)->format('d/m/Y') }}.</p>
            @endif
            <p>Documento gerado em {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>