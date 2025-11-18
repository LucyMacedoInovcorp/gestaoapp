<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Proposta {{ $proposta->numero }}</title>
    <style>
        body {
            margin: 0;
            padding: 15mm;
            font-family: Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #333;
        }
        
        .header {
            border-bottom: 2px solid #D4AF37;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .header-content {
            width: 100%;
            display: table;
        }
        
        .logo-section {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }
        
        .document-info {
            display: table-cell;
            vertical-align: top;
            text-align: right;
            width: 50%;
        }
        
        .logo {
            background: #D4AF37;
            color: white;
            padding: 8px 15px;
            font-size: 18pt;
            font-weight: bold;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 8px;
        }
        
        .company-name {
            font-size: 12pt;
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }
        
        .company-details {
            font-size: 9pt;
            color: #666;
            line-height: 1.4;
        }
        
        .document-title {
            font-size: 20pt;
            font-weight: bold;
            color: #D4AF37;
            margin-bottom: 5px;
        }
        
        .document-number {
            font-size: 12pt;
            color: #333;
            font-weight: bold;
        }
        
        .info-section {
            width: 100%;
            display: table;
            margin: 20px 0;
        }
        
        .client-info {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            padding-right: 20px;
        }
        
        .order-info {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 10px;
            background: #f9f9f9;
        }
        
        .info-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 10pt;
        }
        
        .info-content {
            font-size: 9pt;
            line-height: 1.4;
        }
        
        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 9pt;
        }
        
        .services-table th {
            background: #f5f5f5;
            border: 1px solid #ddd;
            padding: 8px;
            font-weight: bold;
            text-align: left;
            font-size: 8pt;
            text-transform: uppercase;
        }
        
        .services-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            vertical-align: top;
        }
        
        .services-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals-section {
            width: 50%;
            float: right;
            margin: 20px 0;
        }
        
        .totals-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9pt;
        }
        
        .totals-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            background: #f9f9f9;
        }
        
        .totals-table .total-row {
            background: #D4AF37;
            color: white;
            font-weight: bold;
        }
        
        .terms-section {
            clear: both;
            margin: 30px 0 20px 0;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f9f9f9;
            font-size: 8pt;
        }
        
        .terms-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        
        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 8pt;
            color: #666;
        }
        
        .footer-content {
            width: 100%;
            display: table;
        }
        
        .footer-left {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .footer-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            text-align: right;
        }
        
        .amount {
            font-weight: bold;
            color: #2c5530;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo">THP</div>
                <div class="company-name">TECHHARDWARE PRO</div>
                <div class="company-details">
                    Avenida Principal, 123 - 2.º A<br>
                    LISBOA<br>
                    1000-000 LISBOA
                </div>
            </div>
            <div class="document-info">
                <div class="document-title">PROPOSTA</div>
                <div class="document-number">{{ $proposta->numero }}</div>
            </div>
        </div>
    </div>

    <!-- Client and Order Info -->
    <div class="info-section">
        <div class="client-info">
            <div class="info-box">
                <div class="info-title">Cliente Nº {{ $proposta->cliente->id ?? 'N/A' }}</div>
                <div class="info-content">
                    <strong>{{ $proposta->cliente->nome ?? 'Cliente não definido' }}</strong><br>
                    @if($proposta->cliente && $proposta->cliente->email)
                        {{ $proposta->cliente->email }}<br>
                    @endif
                    @if($proposta->cliente && $proposta->cliente->telefone)
                        {{ $proposta->cliente->telefone }}<br>
                    @endif
                    @if($proposta->cliente && $proposta->cliente->morada)
                        {{ $proposta->cliente->morada }}
                    @endif
                </div>
            </div>
        </div>
        <div class="order-info">
            <div class="info-box">
                <div class="info-title">Edição de {{ $dataEmissao }}</div>
                <div class="info-content">
                    <strong>{{ $proposta->numero }}</strong><br>
                    Data: {{ $proposta->data_proposta ? $proposta->data_proposta->format('d/m/Y') : $dataEmissao }}
                </div>
            </div>
        </div>
    </div>

    <!-- Services Table -->
    <table class="services-table">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="45%">SERVIÇO</th>
                <th width="10%">Qtd.</th>
                <th width="10%">Preço</th>
                <th width="15%">Desc.</th>
                <th width="15%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposta->linhas as $index => $linha)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $linha->artigo->nome ?? 'Artigo não definido' }}</strong>
                    @if($linha->artigo && $linha->artigo->descricao)
                        <br><small>{{ $linha->artigo->descricao }}</small>
                    @endif
                </td>
                <td class="text-center">{{ number_format($linha->quantidade, 0) }} Un</td>
                <td class="text-right">{{ number_format($linha->preco_unitario, 2, ',', '.') }} €</td>
                <td class="text-center">{{ $linha->desconto ?? 0,00 }}%</td>
                <td class="text-right amount">{{ number_format($linha->total, 2, ',', '.') }} €</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals Section -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td><strong>Subtotal</strong></td>
                <td class="text-right amount">{{ number_format($subtotal, 2, ',', '.') }} €</td>
            </tr>
            <tr>
                <td><strong>Desconto Linha</strong></td>
                <td class="text-right">{{ number_format(0, 2, ',', '.') }} €</td>
            </tr>
            @if($descontoGeral > 0)
            <tr>
                <td><strong>Desconto Geral</strong> {{ number_format($descontoGeral, 2, ',', '.') }}%</td>
                <td class="text-right">{{ number_format($valorDesconto, 2, ',', '.') }} €</td>
            </tr>
            @endif
            <tr>
                <td><strong>Total sem IVA</strong></td>
                <td class="text-right amount">{{ number_format($totalSemIva, 2, ',', '.') }} €</td>
            </tr>
            <tr>
                <td><strong>IVA</strong> {{ number_format($iva, 1, ',', '.') }}%</td>
                <td class="text-right">{{ number_format($valorIva, 2, ',', '.') }} €</td>
            </tr>
            <tr class="total-row">
                <td><strong>Total com IVA</strong></td>
                <td class="text-right"><strong>{{ number_format($totalComIva, 2, ',', '.') }} €</strong></td>
            </tr>
        </table>
    </div>

    <!-- Terms and Conditions -->
    <div class="terms-section">
        <div class="terms-title">Termos e Condições</div>
        <div>
            <strong>Prazo Entrega:</strong> {{ $proposta->prazo_entrega ?? '30 DIAS' }}<br>
            <strong>Condições de Pagamento:</strong> {{ $proposta->condicoes_pagamento ?? 'Pagamento a 30 dias' }}<br>
            <strong>Validade:</strong> {{ $proposta->validade ?? '30 dias' }}<br>
            <strong>Observações:</strong> {{ $proposta->observacoes ?? 'Esta proposta é válida por 30 dias.' }}<br><br>
            
            <small>
                *Valor em percentagem incluído.<br>
                IBAN PT50 0033 0000 00017871875 05 (Millennium bcp)<br>
                IBAN PT50 0018 0000 00003904613 32 (Santander)
            </small>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-left">
                <strong>Contactos</strong><br>
                Rua António Sande 5B 1500-048 Lisboa<br>
                T 217 710 850 (chamada para a rede fixa nacional)<br>
                M 931 694 069 (chamada para a rede móvel nacional)<br>
                geral@gap.com<br>
                www.gap.com
            </div>
            <div class="footer-right">
                <strong>Este documento não serve de fatura</strong><br><br>
                Entidade: {{ $proposta->cliente->id ?? 'N/A' }}<br>
                Referência: {{ $proposta->numero }}<br>
                Valor: {{ number_format($totalComIva, 2, ',', '.') }} €<br><br>
                Pág 1 de 1
            </div>
        </div>
    </div>
</body>
</html>