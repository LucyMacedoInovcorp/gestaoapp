<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposta {{ $proposta->numero }}</title>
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
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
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
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .info-left, .info-right {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding: 10px;
        }
        
        .info-left {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        
        .info-right {
            background-color: #fff;
            border: 1px solid #e2e8f0;
        }
        
        .info-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            color: #2563eb;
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
            background-color: #2563eb;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        
        .table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals {
            margin-top: 20px;
            display: table;
            width: 100%;
        }
        
        .totals-spacer {
            display: table-cell;
            width: 60%;
        }
        
        .totals-content {
            display: table-cell;
            width: 40%;
            vertical-align: top;
        }
        
        .total-line {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        
        .total-label {
            display: table-cell;
            text-align: right;
            padding-right: 10px;
            font-weight: bold;
        }
        
        .total-value {
            display: table-cell;
            text-align: right;
            width: 100px;
        }
        
        .total-final {
            border-top: 2px solid #2563eb;
            padding-top: 5px;
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 10px;
            color: #666;
        }
        
        .observations {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        
        .observations-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #2563eb;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <div class="company-name">{{ config('app.name', 'Empresa') }}</div>
        <div class="document-title">PROPOSTA COMERCIAL</div>
        <div class="document-number">Nº {{ $proposta->numero }}</div>
    </div>
    
    <!-- Informações da Proposta e Cliente -->
    <div class="info-section">
        <div class="info-left">
            <div class="info-title">DADOS DA PROPOSTA</div>
            <div class="info-item"><strong>Número:</strong> {{ $proposta->numero }}</div>
            <div class="info-item"><strong>Data:</strong> {{ $proposta->data_proposta->format('d/m/Y') }}</div>
            @if($proposta->validade)
            <div class="info-item"><strong>Validade:</strong> {{ $proposta->validade->format('d/m/Y') }}</div>
            @endif
            <div class="info-item"><strong>Estado:</strong> 
                @if($proposta->estado === 'rascunho')
                    Rascunho
                @else
                    Fechado
                @endif
            </div>
        </div>
        
        <div class="info-right">
            <div class="info-title">DADOS DO CLIENTE</div>
            @if($proposta->cliente)
            <div class="info-item"><strong>Nome:</strong> {{ $proposta->cliente->nome }}</div>
            @if($proposta->cliente->nif)
            <div class="info-item"><strong>NIF:</strong> {{ $proposta->cliente->nif }}</div>
            @endif
            @if($proposta->cliente->morada)
            <div class="info-item"><strong>Morada:</strong> {{ $proposta->cliente->morada }}</div>
            @endif
            @if($proposta->cliente->codigo_postal)
            <div class="info-item"><strong>Código Postal:</strong> {{ $proposta->cliente->codigo_postal }}</div>
            @endif
            @if($proposta->cliente->email)
            <div class="info-item"><strong>Email:</strong> {{ $proposta->cliente->email }}</div>
            @endif
            @if($proposta->cliente->telefone)
            <div class="info-item"><strong>Telefone:</strong> {{ $proposta->cliente->telefone }}</div>
            @endif
            @endif
        </div>
    </div>
    
    <!-- Tabela de Artigos -->
    <table class="table">
        <thead>
            <tr>
                <th>Artigo</th>
                <th class="text-center">Qtd</th>
                <th class="text-right">Preço Unit.</th>
                <th class="text-right">Desc. %</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">IVA 23%</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposta->linhas as $linha)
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
                <td class="text-center">{{ number_format($linha->quantidade, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->preco_unitario, 2, ',', '.') }}</td>
                <td class="text-right">{{ number_format($linha->desconto_percentagem ?? 0, 1) }}%</td>
                <td class="text-right">€ {{ number_format($linha->subtotal_com_desconto, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->valor_iva, 2, ',', '.') }}</td>
                <td class="text-right">€ {{ number_format($linha->valor_total, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Totais -->
    <div class="totals">
        <div class="totals-spacer"></div>
        <div class="totals-content">
            @php
                $subtotal = $proposta->linhas->sum('subtotal');
                $desconto = $proposta->linhas->sum('valor_desconto');
                $subtotal_com_desconto = $proposta->linhas->sum('subtotal_com_desconto');
                $iva = $proposta->linhas->sum('valor_iva');
                $total = $proposta->valor_total;
            @endphp
            
            <div class="total-line">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">€ {{ number_format($subtotal, 2, ',', '.') }}</div>
            </div>
            
            @if($desconto > 0)
            <div class="total-line">
                <div class="total-label">Desconto:</div>
                <div class="total-value">- € {{ number_format($desconto, 2, ',', '.') }}</div>
            </div>
            
            <div class="total-line">
                <div class="total-label">Subtotal c/ Desconto:</div>
                <div class="total-value">€ {{ number_format($subtotal_com_desconto, 2, ',', '.') }}</div>
            </div>
            @endif
            
            <div class="total-line">
                <div class="total-label">IVA (23%):</div>
                <div class="total-value">€ {{ number_format($iva, 2, ',', '.') }}</div>
            </div>
            
            <div class="total-line total-final">
                <div class="total-label">TOTAL GERAL:</div>
                <div class="total-value">€ {{ number_format($total, 2, ',', '.') }}</div>
            </div>
        </div>
    </div>
    
    <!-- Observações -->
    @if($proposta->observacoes)
    <div class="observations">
        <div class="observations-title">OBSERVAÇÕES</div>
        <div>{{ $proposta->observacoes }}</div>
    </div>
    @endif
    
    <!-- Rodapé -->
    <div class="footer">
        <div class="text-center">
            <p>Esta proposta é válida até {{ $proposta->validade ? $proposta->validade->format('d/m/Y') : 'data não especificada' }}.</p>
            <p>Documento gerado em {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>
</html>