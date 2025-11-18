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
            <div class="logo">{{ $empresa->nome ?? 'THP' }}</div>
            <div class="company-name">{{ strtoupper($empresa->nome ?? 'TECHHARDWARE PRO') }}</div>
            <div class="company-details">
                {{ $empresa->morada ?? 'Parque Tecnológico, Edifício B - 3.º Piso' }}<br>
                @if($empresa && $empresa->codigo_postal)
                    {{ $empresa->codigo_postal }}
                @endif
                @if($empresa && $empresa->localidade)
                    {{ $empresa->localidade }}
                @endif
            </div>
        </div>
        <div class="header-right">
            <div class="document-title">ENCOMENDA</div>
            <div class="document-number">{{ $encomenda->numero }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="info-section">
        <div class="client-info">
            <div class="info-box">
                <div class="info-title">
                    @if($encomenda->tipo === 'fornecedor')
                        Fornecedor Nº {{ $encomenda->fornecedor->id ?? 'N/A' }}
                    @else
                        Cliente Nº {{ $encomenda->cliente->id ?? 'N/A' }}
                    @endif
                </div>
                <div class="info-content">
                    @if($encomenda->tipo === 'fornecedor' && $encomenda->fornecedor)
                        <strong>{{ $encomenda->fornecedor->nome }}</strong><br>
                        @if($encomenda->fornecedor->email)
                            Email: {{ $encomenda->fornecedor->email }}<br>
                        @endif
                        @if($encomenda->fornecedor->telefone)
                            Tel: {{ $encomenda->fornecedor->telefone }}<br>
                        @endif
                        @if($encomenda->fornecedor->nif)
                            NIF: {{ $encomenda->fornecedor->nif }}<br>
                        @endif
                        @if($encomenda->fornecedor->morada)
                            {{ $encomenda->fornecedor->morada }}<br>
                        @endif
                        @if($encomenda->fornecedor->codigo_postal)
                            {{ $encomenda->fornecedor->codigo_postal }}<br>
                        @endif
                        @if($encomenda->fornecedor->localidade)
                            {{ $encomenda->fornecedor->localidade }}
                        @endif
                    @elseif($encomenda->cliente)
                        <strong>{{ $encomenda->cliente->nome }}</strong><br>
                        @if($encomenda->cliente->email)
                            Email: {{ $encomenda->cliente->email }}<br>
                        @endif
                        @if($encomenda->cliente->telefone)
                            Tel: {{ $encomenda->cliente->telefone }}<br>
                        @endif
                        @if($encomenda->cliente->nif)
                            NIF: {{ $encomenda->cliente->nif }}<br>
                        @endif
                        @if($encomenda->cliente->morada)
                            {{ $encomenda->cliente->morada }}<br>
                        @endif
                        @if($encomenda->cliente->codigo_postal)
                            {{ $encomenda->cliente->codigo_postal }}<br>
                        @endif
                        @if($encomenda->cliente->localidade)
                            {{ $encomenda->cliente->localidade }}
                        @endif
                    @else
                        <strong>Não definido</strong>
                    @endif
                </div>
            </div>
        </div>
        <div class="order-info">
            <div class="info-box">
                <div class="info-title">Dados da Encomenda - {{ $dataEmissao }}</div>
                <div class="info-content">
                    <strong>Número:</strong> {{ $encomenda->numero }}<br>
                    <strong>Data:</strong> {{ $encomenda->data_proposta ? $encomenda->data_proposta->format('d/m/Y') : $dataEmissao }}<br>
                    <strong>Estado:</strong> {{ ucfirst($encomenda->estado) }}<br>
                    <strong>Tipo:</strong> {{ $encomenda->tipo === 'fornecedor' ? 'Encomenda de Fornecedor' : 'Encomenda de Cliente' }}<br>
                    @if($encomenda->validade)
                        <strong>Validade:</strong> {{ $encomenda->validade }}<br>
                    @endif
                    @if($encomenda->proposta_id)
                        <strong>Proposta Origem:</strong> {{ $encomenda->proposta->numero ?? 'N/A' }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div style="margin: 25px 0 15px 0;">
        <h4 style="color: #D4AF37; margin-bottom: 10px; font-size: 12px; font-weight: bold;">HARDWARE E COMPONENTES TECNOLÓGICOS</h4>
    </div>
    
    <table class="services-table">
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="8%">Ref.</th>
                <th width="38%">ARTIGO</th>
                <th width="10%">Qtd.</th>
                <th width="12%">Preço Unit.</th>
                <th width="8%">Desc.</th>
                <th width="12%">Subtotal</th>
                <th width="8%">
                    @if($encomenda->tipo === 'fornecedor')
                        Forn.
                    @else
                        Status
                    @endif
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomenda->linhas as $index => $linha)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center; font-size: 8px;">
                    {{ $linha->artigo->referencia ?? 'N/A' }}
                </td>
                <td>
                    <strong>{{ $linha->artigo->nome ?? 'Artigo não definido' }}</strong>
                    @if($linha->artigo && $linha->artigo->descricao)
                        <br><small style="color: #666; font-size: 7px;">{{ Str::limit($linha->artigo->descricao, 60) }}</small>
                    @endif
                    @if($linha->artigo && $linha->artigo->categoria)
                        <br><small style="color: #999; font-size: 7px;">Categoria: {{ $linha->artigo->categoria }}</small>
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
                <td style="text-align: center; font-size: 7px;">
                    @if($encomenda->tipo === 'fornecedor' && $linha->fornecedor)
                        {{ Str::limit($linha->fornecedor->nome, 15) }}
                    @else
                        <span style="color: #28a745;">✓ OK</span>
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
        <h4 style="color: #D4AF37; margin-bottom: 10px;">Condições e Informações da Encomenda</h4>
        <div style="font-size: 9px; line-height: 1.4;">
            <div style="display: table; width: 100%;">
                <div style="display: table-cell; width: 50%; padding-right: 15px;">
                    <strong>PRAZOS E CONDIÇÕES:</strong><br>
                    <strong>Prazo de Entrega:</strong> {{ $encomenda->prazo_entrega ?? 'A definir' }}<br>
                    <strong>Condições de Pagamento:</strong> {{ $encomenda->condicoes_pagamento ?? 'Conforme acordo estabelecido' }}<br>
                    <strong>Validade da Encomenda:</strong> {{ $encomenda->validade ?? '30 dias a partir da data de emissão' }}<br>
                    <strong>Data de Criação:</strong> {{ $encomenda->created_at ? $encomenda->created_at->format('d/m/Y H:i') : 'N/A' }}<br>
                    @if($encomenda->proposta_id)
                        <strong>Proposta de Origem:</strong> {{ $encomenda->proposta->numero ?? 'N/A' }}<br>
                    @endif
                </div>
                <div style="display: table-cell; width: 50%; padding-left: 15px;">
                    <strong>DETALHES TÉCNICOS:</strong><br>
                    <strong>Tipo de Encomenda:</strong> {{ $encomenda->tipo === 'fornecedor' ? 'Encomenda a Fornecedor' : 'Encomenda de Cliente' }}<br>
                    <strong>Estado Atual:</strong> {{ ucfirst($encomenda->estado) }}<br>
                    <strong>Número de Itens:</strong> {{ $encomenda->linhas->count() }} artigos diferentes<br>
                    <strong>Quantidade Total:</strong> {{ number_format($encomenda->linhas->sum('quantidade'), 0) }} unidades<br>
                    <strong>Última Atualização:</strong> {{ $encomenda->updated_at ? $encomenda->updated_at->format('d/m/Y H:i') : 'N/A' }}<br>
                </div>
            </div>
            
            <hr style="margin: 10px 0; border: 0; border-top: 1px solid #ddd;">
            
            <strong>OBSERVAÇÕES GERAIS:</strong><br>
            {{ $encomenda->observacoes ?? 'Esta encomenda está sujeita às condições gerais de venda/compra. Todos os preços indicados incluem IVA à taxa legal em vigor. Os prazos de entrega são indicativos e podem sofrer alterações devido a condições de mercado ou disponibilidade de stock.' }}<br><br>
            
            <small style="color: #666;">
                <strong>INFORMAÇÕES BANCÁRIAS:</strong><br>
                @if($empresa && $empresa->iban)
                    IBAN: {{ $empresa->iban }}
                    @if($empresa->banco)
                        ({{ $empresa->banco }})
                    @endif
                    <br>
                @endif
                *Valores em EUR. Documento gerado automaticamente pelo sistema.
            </small>
        </div>
    </div>

    <div class="footer">
        <div class="footer-left">
            <strong>{{ $empresa->nome ?? 'TechHardware Pro' }}</strong><br>
            @if($empresa)
                {{ $empresa->morada }}
                @if($empresa->codigo_postal) {{ $empresa->codigo_postal }}@endif
                @if($empresa->localidade) {{ $empresa->localidade }}@endif
                <br>
                @if($empresa->telefone)
                    T {{ $empresa->telefone }}<br>
                @endif
                @if($empresa->email)
                    Email: {{ $empresa->email }}<br>
                @endif
                @if($empresa->website)
                    Web: {{ $empresa->website }}<br>
                @endif
                @if($empresa->nif)
                    NIF: {{ $empresa->nif }}
                @endif
            @else
                Rua António Sande 5B 1500-048 Lisboa<br>
                T 217 710 850<br>
                Email: geral@gap.com | Web: www.gap.com<br>
                NIF: 123456789
            @endif
        </div>
        <div class="footer-right">
            <strong>{{ $encomenda->tipo === 'fornecedor' ? 'ENCOMENDA A FORNECEDOR' : 'ENCOMENDA DE CLIENTE' }}</strong><br>
            <strong>Este documento não serve de fatura</strong><br><br>
            
            <strong>RESUMO DO DOCUMENTO:</strong><br>
            @if($encomenda->tipo === 'fornecedor')
                Fornecedor ID: {{ $encomenda->fornecedor->id ?? 'N/A' }} - {{ Str::limit($encomenda->fornecedor->nome ?? 'N/A', 20) }}<br>
            @else
                Cliente ID: {{ $encomenda->cliente->id ?? 'N/A' }} - {{ Str::limit($encomenda->cliente->nome ?? 'N/A', 20) }}<br>
            @endif
            
            Referência: {{ $encomenda->numero }}<br>
            Estado: {{ ucfirst($encomenda->estado) }} | Itens: {{ $encomenda->linhas->count() }}<br>
            Valor Total: {{ number_format($totalComIva, 2, ',', '.') }} € (IVA incl.)<br>
            Gerado em: {{ $dataEmissao }} às {{ now()->format('H:i') }}<br><br>
            
            <strong>Pág 1 de 1</strong>
        </div>
    </div>
</body>
</html>