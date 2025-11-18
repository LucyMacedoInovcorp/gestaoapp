<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposta {{ $proposta->numero }}</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.3;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .container {
            padding: 20px;
            max-width: 100%;
        }
        
        /* Cabeçalho com logo e informações da empresa */
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 3px solid #B8860B;
            padding-bottom: 15px;
        }
        
        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: middle;
        }
        
        .header-right {
            display: table-cell;
            width: 40%;
            vertical-align: middle;
            text-align: right;
        }
        
        .logo-section {
            background-color: #B8860B;
            color: white;
            padding: 8px 12px;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .logo-text {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        .company-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .company-details {
            font-size: 9px;
            line-height: 1.2;
            color: #666;
        }
        
        .document-info {
            text-align: right;
        }
        
        .document-type {
            font-size: 14px;
            font-weight: bold;
            color: #B8860B;
            margin-bottom: 5px;
        }
        
        .document-number {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .document-details {
            font-size: 9px;
            color: #666;
        }
        
        /* Informações Cliente/Fornecedor */
        .client-info {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }
        
        .client-left, .client-right {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding: 0 10px;
        }
        
        .client-left {
            border-right: 1px solid #ddd;
        }
        
        .client-box {
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #fafafa;
        }
        
        .client-title {
            font-weight: bold;
            font-size: 10px;
            color: #B8860B;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .client-detail {
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        /* Tabela de Produtos/Serviços */
        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        
        .services-table th {
            background-color: #B8860B;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
        }
        
        .services-table td {
            padding: 6px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: top;
        }
        
        .services-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .item-description {
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .item-details {
            color: #666;
            font-size: 9px;
            line-height: 1.2;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        /* Resumo Financeiro */
        .financial-summary {
            display: table;
            width: 100%;
            margin-top: 20px;
        }
        
        .summary-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 20px;
        }
        
        .summary-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .terms-box {
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #fafafa;
        }
        
        .terms-title {
            font-weight: bold;
            font-size: 10px;
            color: #B8860B;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .terms-content {
            font-size: 9px;
            line-height: 1.3;
        }
        
        .totals-box {
            border: 1px solid #ddd;
            background-color: white;
        }
        
        .total-line {
            display: table;
            width: 100%;
            padding: 5px 10px;
            border-bottom: 1px solid #eee;
        }
        
        .total-label {
            display: table-cell;
            font-size: 10px;
            text-align: right;
            padding-right: 15px;
        }
        
        .total-value {
            display: table-cell;
            font-size: 10px;
            text-align: right;
            width: 80px;
            font-weight: bold;
        }
        
        .total-final {
            background-color: #B8860B;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }
        
        .total-final .total-label,
        .total-final .total-value {
            color: white;
            font-size: 12px;
        }
        
        /* Rodapé */
        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            display: table;
            width: 100%;
        }
        
        .footer-left {
            display: table-cell;
            width: 70%;
            vertical-align: top;
        }
        
        .footer-right {
            display: table-cell;
            width: 30%;
            vertical-align: top;
            text-align: center;
        }
        
        .contact-info {
            font-size: 8px;
            line-height: 1.3;
            color: #666;
        }
        
        .signature-box {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: center;
            background-color: #fafafa;
        }
        
        .signature-title {
            font-size: 9px;
            font-weight: bold;
            color: #B8860B;
            margin-bottom: 10px;
        }
        
        .signature-line {
            border-bottom: 1px solid #666;
            margin: 20px 0 5px 0;
            height: 1px;
        }
        
        .signature-name {
            font-size: 8px;
            color: #666;
        }
        
        /* Página */
        .page-number {
            text-align: center;
            font-size: 8px;
            color: #666;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cabeçalho -->
        <div class="header">
            <div class="header-left">
                <div class="logo-section">
                    <div class="logo-text">GAP</div>
                </div>
                <div class="company-name">{{ config('app.name', 'TECHHARDWARE PRO') }}</div>
                <div class="company-details">
                    <!-- Adicionar aqui os dados da empresa -->
                    Rua da Tecnologia, 123<br>
                    1000-001 Lisboa<br>
                    NIF: 123456789
                </div>
            </div>
            <div class="header-right">
                <div class="document-type">PROPOSTA</div>
                <div class="document-number">{{ $proposta->numero }}</div>
                <div class="document-details">
                    <strong>Edição</strong> de <strong>{{ $proposta->data_proposta->format('d/m/Y') }}</strong><br>
                    @if($proposta->validade)
                    <strong>Válida até:</strong> {{ $proposta->validade->format('d/m/Y') }}
                    @endif
                </div>
            </div>
        </div>

        <!-- Informações do Cliente -->
        <div class="client-info">
            <div class="client-left">
                @if($proposta->cliente)
                <div class="client-box">
                    <div class="client-title">Cliente</div>
                    <div class="client-detail"><strong>{{ $proposta->cliente->nome }}</strong></div>
                    @if($proposta->cliente->nif)
                    <div class="client-detail">NIF: {{ $proposta->cliente->nif }}</div>
                    @endif
                    @if($proposta->cliente->morada)
                    <div class="client-detail">{{ $proposta->cliente->morada }}</div>
                    @endif
                    @if($proposta->cliente->codigo_postal && $proposta->cliente->localidade)
                    <div class="client-detail">{{ $proposta->cliente->codigo_postal }} {{ $proposta->cliente->localidade }}</div>
                    @endif
                    @if($proposta->cliente->email)
                    <div class="client-detail">{{ $proposta->cliente->email }}</div>
                    @endif
                    @if($proposta->cliente->telefone)
                    <div class="client-detail">Tel: {{ $proposta->cliente->telefone }}</div>
                    @endif
                </div>
                @endif
            </div>
            <div class="client-right">
                <div class="client-box">
                    <div class="client-title">Contribuinte</div>
                    <div class="client-detail"><strong>{{ $proposta->cliente?->nif ?? 'N/A' }}</strong></div>
                    <div class="client-detail" style="margin-top: 10px;">
                        <strong>Referência:</strong> {{ $proposta->numero }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Serviços/Produtos -->
        <table class="services-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Nº</th>
                    <th style="width: 40%;">Serviço</th>
                    <th style="width: 10%; text-align: center;">Qtd</th>
                    <th style="width: 10%; text-align: center;">Un</th>
                    <th style="width: 10%; text-align: right;">Preço Unit.</th>
                    <th style="width: 8%; text-align: center;">Desc %</th>
                    <th style="width: 12%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proposta->linhas as $index => $linha)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        @if($linha->artigo)
                        <div class="item-description">{{ $linha->artigo->nome }}</div>
                        <div class="item-details">
                            @if($linha->artigo->referencia)
                            Ref: {{ $linha->artigo->referencia }}<br>
                            @endif
                            @if($linha->observacoes)
                            {{ $linha->observacoes }}
                            @endif
                        </div>
                        @else
                        Artigo não encontrado
                        @endif
                    </td>
                    <td class="text-center">{{ number_format($linha->quantidade, 0, ',', '.') }}</td>
                    <td class="text-center">Un</td>
                    <td class="text-right">{{ number_format($linha->preco_unitario, 2, ',', '.') }} €</td>
                    <td class="text-center">{{ number_format($linha->desconto_percentagem ?? 0, 1, ',', '.') }}%</td>
                    <td class="text-right">{{ number_format($linha->total, 2, ',', '.') }} €</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Resumo Financeiro -->
        <div class="financial-summary">
            <div class="summary-left">
                <div class="terms-box">
                    <div class="terms-title">Termos e Condições</div>
                    <div class="terms-content">
                        <strong>Prazo Entrega:</strong> 30 DIAS<br>
                        <strong>Condições de Pagamento:</strong> 
                        @if($proposta->condicoes_pagamento)
                            {{ $proposta->condicoes_pagamento }}
                        @else
                            Pronto Pagamento
                        @endif<br>
                        <strong>Validade:</strong> 
                        @if($proposta->validade)
                            {{ $proposta->validade->format('d/m/Y') }}
                        @else
                            30 dias
                        @endif<br><br>
                        
                        @if($proposta->observacoes)
                        <strong>Observações:</strong><br>
                        {{ $proposta->observacoes }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="summary-right">
                <div class="totals-box">
                    @php
                        $subtotal = $proposta->linhas->sum('subtotal');
                        $descontoTotal = $proposta->linhas->sum('desconto_valor');
                        $ivaTotal = $proposta->linhas->sum('iva_valor');
                        $totalSemIva = $subtotal - $descontoTotal;
                        $totalComIva = $proposta->valor_total;
                    @endphp
                    <div class="total-line">
                        <div class="total-label">Subtotal</div>
                        <div class="total-value">{{ number_format($subtotal, 2, ',', '.') }} €</div>
                    </div>
                    @if($descontoTotal > 0)
                    <div class="total-line">
                        <div class="total-label">Desconto Geral</div>
                        <div class="total-value">-{{ number_format($descontoTotal, 2, ',', '.') }} €</div>
                    </div>
                    @endif
                    <div class="total-line">
                        <div class="total-label">Total s/ IVA</div>
                        <div class="total-value">{{ number_format($totalSemIva, 2, ',', '.') }} €</div>
                    </div>
                    <div class="total-line">
                        <div class="total-label">IVA</div>
                        <div class="total-value">{{ number_format($ivaTotal, 2, ',', '.') }} €</div>
                    </div>
                    <div class="total-line total-final">
                        <div class="total-label">Total Geral</div>
                        <div class="total-value">{{ number_format($totalComIva, 2, ',', '.') }} €</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rodapé -->
        <div class="footer">
            <div class="footer-left">
                <div class="contact-info">
                    <strong>Contactos</strong><br>
                    Rua da Tecnologia, 123 1000-001 Lisboa<br>
                    T 217 XXX XXX (chamada para a rede fixa nacional)<br>
                    M 91X XXX XXX (chamada para a rede móvel nacional)<br>
                    geral@techhardwarepro.com<br>
                    www.techhardwarepro.com
                </div>
            </div>
            <div class="footer-right">
                <div class="signature-box">
                    <div class="signature-title">Entidade</div>
                    <div>Referência: {{ substr($proposta->numero, -6) }}</div>
                    <div>Valor: {{ number_format($proposta->valor_total, 2, ',', '.') }} €</div>
                    <div class="signature-line"></div>
                    <div class="signature-name">Assinatura Digital</div>
                </div>
            </div>
        </div>

        <!-- Número da Página -->
        <div class="page-number">
            Pág 1 de 1
        </div>
    </div>
</body>
</html>