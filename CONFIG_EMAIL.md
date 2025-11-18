# Configuração de Email para GestãoApp

## Problema Identificado
O sistema estava configurado com `MAIL_MAILER=log`, o que significa que os emails são apenas registados nos logs em vez de serem enviados realmente.

## Soluções de SMTP Disponíveis

### 1. Gmail (Recomendado para testes)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-de-aplicativo
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="seu-email@gmail.com"
MAIL_FROM_NAME="GestãoApp"
```

**Importante para Gmail:**
- Não use a senha normal da conta
- Use uma "Senha de Aplicativo" gerada no Google Account
- Ative a verificação em 2 etapas primeiro
- Vá para: https://myaccount.google.com/apppasswords

### 2. Outlook/Hotmail
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@outlook.com
MAIL_PASSWORD=sua-senha
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="seu-email@outlook.com"
MAIL_FROM_NAME="GestãoApp"
```

### 3. SMTP da InovCorp (se disponível)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.inovcorp.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@inovcorp.com
MAIL_PASSWORD=sua-senha
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@inovcorp.com"
MAIL_FROM_NAME="GestãoApp"
```

### 4. Mailtrap (Para testes em desenvolvimento)
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu-username-mailtrap
MAIL_PASSWORD=sua-senha-mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@gestaoapp.local"
MAIL_FROM_NAME="GestãoApp"
```

## Passos para Configurar

1. **Editar o arquivo .env:**
   - Substitua as configurações de MAIL_* com uma das opções acima
   - Guarde o arquivo

2. **Limpar cache:**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

3. **Testar email:**
   - Acesse: http://localhost/test-email
   - Ou teste através da funcionalidade de pagamento de faturas

## Como Funciona no Sistema

1. **Marcar fatura como paga:**
   - Vá para "Financeiro > Faturas-Fornecedor"
   - Clique em "Marcar como Paga" numa fatura
   - **Marque a checkbox "Enviar confirmação por email ao fornecedor"**
   - O email será enviado para o email cadastrado no fornecedor

2. **Verificar se funcionou:**
   - Verifique se o email chegou na caixa de entrada
   - Se não chegou, verifique a pasta de spam
   - Verifique os logs em `storage/logs/laravel.log`

## Troubleshooting

### Email não é enviado:
1. Verifique se as credenciais estão corretas
2. Verifique se a porta/encryption está correta
3. Verifique os logs: `storage/logs/laravel.log`
4. Teste com a rota `/test-email`

### Erro de autenticação:
- Gmail: Certifique-se de usar senha de aplicativo
- Outros: Verifique username/password

### Email vai para spam:
- Normal em ambiente de desenvolvimento
- Em produção, configure SPF/DKIM records