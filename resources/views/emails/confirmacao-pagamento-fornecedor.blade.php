<!DOCTYPE html>
<html>
<head>
    <title>Comprovativo de Pagamento</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }
        .detail-row {
            margin: 10px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 3px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 150px;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Comprovativo de Pagamento</h1>
    </div>
    
    <div class="content">
        <p>Estimado(a) {{ $fornecedor->nome }},</p>
        
        <p>Enviamos em anexo o comprovativo de pagamento da fatura {{ $fatura->numero }}.</p>
        
        <h3>Detalhes da Fatura:</h3>
        
        <div class="detail-row">
            <span class="label">Número:</span>
            {{ $fatura->numero }}
        </div>
        
        <div class="detail-row">
            <span class="label">Data da Fatura:</span>
            {{ $fatura->data_fatura->format('d/m/Y') }}
        </div>
        
        <div class="detail-row">
            <span class="label">Data de Vencimento:</span>
            {{ $fatura->data_vencimento->format('d/m/Y') }}
        </div>
        
        <div class="detail-row">
            <span class="label">Valor Total:</span>
            <span class="amount">€ {{ number_format($fatura->valor_total, 2, ',', '.') }}</span>
        </div>
        
        <div class="detail-row">
            <span class="label">Data do Pagamento:</span>
            {{ $fatura->data_pagamento->format('d/m/Y H:i') }}
        </div>
        
        @if($fatura->encomendaFornecedor)
        <div class="detail-row">
            <span class="label">Encomenda Relacionada:</span>
            {{ $fatura->encomendaFornecedor->numero }}
        </div>
        @endif
        
        @if($fatura->observacoes)
        <div class="detail-row">
            <span class="label">Observações:</span>
            {{ $fatura->observacoes }}
        </div>
        @endif
        
        <p style="margin-top: 30px;">
            <strong>Estado:</strong> <span style="color: #28a745; font-weight: bold;">PAGA</span>
        </p>
        
        <p>Qualquer questão, entre em contacto connosco.</p>
        
        <p>Cumprimentos,<br>
        Equipa Financeira</p>
        
        <div style="text-align: center; margin-top: 30px;">
            <img src="{{ $message->embed(public_path('assets/images/techhardware-pro-logo-hd.svg')) }}" alt="TechHardware Pro" style="max-width: 200px; height: auto;">
        </div>
    </div>
    
    <div class="footer">
        <p>Este é um email automático, por favor não responda diretamente a esta mensagem.</p>
    </div>
</body>
</html>