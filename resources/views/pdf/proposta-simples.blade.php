<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Proposta {{ $proposta->numero }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        
        .header {
            border-bottom: 2px solid #D4AF37;
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: table;
            width: 100%;
        }
        
        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        
        .header-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }
        
        .logo {
            background: #D4AF37;
            color: white;
            padding: 8px 15px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 8px;
        }
        
        .company-name {
            font-size: 12px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .company-details {
            font-size: 10px;
            color: #666;
            line-height: 1.4;
        }
        
        .document-title {
            font-size: 22px;
            font-weight: bold;
            color: #D4AF37;
            margin-bottom: 5px;
        }
        
        .document-number {
            font-size: 14px;
            color: #333;
            font-weight: bold;
        }
        
        .clear {
            clear: both;
        }
        
        .info-section {
            margin: 20px 0;
            width: 100%;
            display: table;
        }
        
        .client-info {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding-right: 2%;
        }
        
        .order-info {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            padding-left: 2%;
        }
        
        .info-box {
            border: 1px solid #ddd;
            padding: 12px;
            background: #f9f9f9;
        }
        
        .info-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            font-size: 11px;
        }
        
        .info-content {
            font-size: 10px;
            line-height: 1.4;
        }
        
        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 9px;
        }
        
        .services-table th,
        .services-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        
        .services-table th {
            background: #f5f5f5;
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
        }
        
        .totals-table {
            width: 300px;
            float: right;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 9px;
        }
        
        .totals-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            background: #f9f9f9;
        }
        
        .total-final {
            background: #D4AF37;
            color: white;
            font-weight: bold;
        }
        
        .terms-section {
            clear: both;
            margin: 30px 0 20px 0;
            padding: 12px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        
        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 9px;
            color: #666;
            display: table;
            width: 100%;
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
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="logo">{{ $empresa->nome ?? config('techhardware.empresa.logo') }}</div>
            <div class="company-name">{{ strtoupper($empresa->nome ?? config('techhardware.empresa.nome')) }}</div>
            <div class="company-details">
                {{ $empresa->morada ?? config('techhardware.empresa.morada') }}<br>
                @if($empresa && $empresa->codigo_postal)
                    {{ $empresa->codigo_postal }}
                @endif
                @if($empresa && $empresa->localidade)
                    {{ $empresa->localidade }}
                @endif
            </div>
        </div>
        <div class="header-right">
            <div class="document-title">PROPOSTA</div>
            <div class="document-number">{{ $proposta->numero }}</div>
        </div>
        <div class="clear"></div>
    </div>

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

    <div style="margin: 25px 0 15px 0;">
        <h4 style="color: #D4AF37; margin-bottom: 10px; font-size: 12px; font-weight: bold;">EQUIPAMENTOS E COMPONENTES</h4>
    </div>
    
    <table class="services-table">
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="8%">Ref.</th>
                <th width="33%">PRODUTO TECNOLÓGICO</th>
                <th width="8%">Qtd.</th>
                <th width="12%">Preço</th>
                <th width="8%">Desc.</th>
                <th width="12%">Subtotal</th>
                <th width="15%">Garantia</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proposta->linhas as $index => $linha)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center; font-size: 8px;">
                    {{ $linha->artigo->referencia ?? 'N/A' }}
                </td>
                <td>
                    <strong>{{ $linha->artigo->nome ?? 'Produto não definido' }}</strong>
                    @if($linha->artigo && $linha->artigo->marca)
                        <br><small style="color: #666; font-size: 8px;">{{ $linha->artigo->marca }} {{ $linha->artigo->modelo ?? '' }}</small>
                    @endif
                    @if($linha->artigo && $linha->artigo->especificacoes_tecnicas)
                        <br><small style="color: #999; font-size: 7px;">{{ Str::limit($linha->artigo->especificacoes_tecnicas, 50) }}</small>
                    @endif
                </td>
                <td style="text-align: center;">
                    {{ number_format($linha->quantidade, 0) }}<br>
                    <small style="color: #666;">Un</small>
                </td>
                <td style="text-align: right;">
                    {{ number_format($linha->preco_unitario, 2, ',', '.') }}<br>
                    <small style="color: #666;">€/un</small>
                </td>
                <td style="text-align: center;">
                    {{ number_format($linha->desconto ?? 0, 1) }}<br>
                    <small style="color: #666;">%</small>
                </td>
                <td style="text-align: right; font-weight: bold;">
                    {{ number_format($linha->total, 2, ',', '.') }}<br>
                    <small style="color: #666;">€</small>
                </td>
                <td style="text-align: center; font-size: 8px;">
                    @if($linha->artigo && $linha->artigo->garantia_meses)
                        {{ $linha->artigo->garantia_meses }} meses
                    @else
                        24 meses
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td><strong>Subtotal</strong></td>
            <td style="text-align: right;">{{ number_format($subtotal, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td><strong>Desconto Linha</strong></td>
            <td style="text-align: right;">{{ number_format(0, 2, ',', '.') }} €</td>
        </tr>
        @if($descontoGeral > 0)
        <tr>
            <td><strong>Desconto Geral</strong> {{ number_format($descontoGeral, 1, ',', '.') }}%</td>
            <td style="text-align: right;">{{ number_format($valorDesconto, 2, ',', '.') }} €</td>
        </tr>
        @endif
        <tr>
            <td><strong>Total sem IVA</strong></td>
            <td style="text-align: right;">{{ number_format($totalSemIva, 2, ',', '.') }} €</td>
        </tr>
        <tr>
            <td><strong>IVA</strong> {{ number_format($iva, 1, ',', '.') }}%</td>
            <td style="text-align: right;">{{ number_format($valorIva, 2, ',', '.') }} €</td>
        </tr>
        <tr class="total-final">
            <td><strong>Total com IVA</strong></td>
            <td style="text-align: right;"><strong>{{ number_format($totalComIva, 2, ',', '.') }} €</strong></td>
        </tr>
    </table>

    <div class="terms-section">
        <h4 style="color: #D4AF37; margin-bottom: 10px;">Termos e Condições</h4>
        <div style="font-size: 9px; line-height: 1.4;">
            <strong>Prazo Entrega:</strong> {{ $proposta->prazo_entrega ?? '30 DIAS' }}<br>
            <strong>Condições de Pagamento:</strong> {{ $proposta->condicoes_pagamento ?? 'Pagamento a 30 dias' }}<br>
            <strong>Validade:</strong> {{ $proposta->validade ?? '30 dias' }}<br>
            <strong>Observações:</strong> {{ $proposta->observacoes ?? 'Esta proposta é válida por 30 dias. Todos os equipamentos incluem garantia do fabricante e suporte técnico TechHardware Pro.' }}<br><br>
            
            <small>
                *Preços incluem IVA. Garantia: 2 anos para hardware, 1 ano para acessórios.<br>
                *Instalação e configuração disponível mediante orçamento.<br>
                @if($empresa && $empresa->iban)
                    IBAN: {{ $empresa->iban }}
                    @if($empresa->banco)
                        ({{ $empresa->banco }})
                    @endif
                    @if($empresa->nome)
                        - {{ $empresa->nome }}
                    @endif
                    <br>
                @endif
            </small>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">
            <strong>{{ $empresa->nome ?? config('techhardware.empresa.nome_completo') }}</strong><br>
            @if($empresa)
                {{ $empresa->morada }}
                @if($empresa->codigo_postal), {{ $empresa->codigo_postal }}@endif
                @if($empresa->localidade) {{ $empresa->localidade }}@endif
                <br>
                @if($empresa->telefone)
                    T {{ $empresa->telefone }}<br>
                @endif
                @if($empresa->email)
                    {{ $empresa->email }}<br>
                @endif
                @if($empresa->website)
                    {{ $empresa->website }}
                @endif
                @if($empresa->nif)
                    | NIF: {{ $empresa->nif }}
                @endif
            @else
                {{ config('techhardware.empresa.morada') }}, {{ config('techhardware.empresa.codigo_postal') }} {{ config('techhardware.empresa.localidade') }}<br>
                {{ config('techhardware.empresa.email_vendas') }}<br>
                {{ config('techhardware.empresa.website') }} | NIF: {{ config('techhardware.empresa.nif') }}
            @endif
        </div>
        <div class="footer-right">
            <strong>Este documento não serve de fatura</strong><br><br>
            Entidade: {{ $proposta->cliente->id ?? 'N/A' }}<br>
            Referência: {{ $proposta->numero }}<br>
            Valor: {{ number_format($totalComIva, 2, ',', '.') }} €<br><br>
            Pág 1 de 1
        </div>
    </div>
</body>
</html>