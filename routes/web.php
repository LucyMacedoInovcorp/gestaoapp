<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

// Rota principal (dashboard)
Route::get('/', function () {
    return view('welcome');
});

// Rota para teste de email (apenas para desenvolvimento)
Route::get('/test-email', function () {
    try {
        Mail::raw('Este é um email de teste do sistema TechHardware Pro.', function ($message) {
            $message->to('destinatario@example.com')
                    ->subject('Teste de Email - TechHardware Pro');
        });
        
        return 'Email enviado com sucesso para lucy.macedo@trainee.inovcorp.com';
    } catch (Exception $e) {
        return 'Erro ao enviar email: ' . $e->getMessage();
    }
})->name('test.email');

// Rota catch-all para Vue Router (SPA)
// Esta rota deve ser a ÚLTIMA para capturar todas as rotas do frontend
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
