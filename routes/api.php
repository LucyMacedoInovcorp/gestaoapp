<?php

use App\Http\Controllers\Api\ArtigoController;
use App\Http\Controllers\Api\ContactoController;
use App\Http\Controllers\Api\EntidadeController;
use App\Http\Controllers\Api\FuncaoContactoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:web');

// Rotas de Entidades
Route::apiResource('entidades', EntidadeController::class);

// Rotas de Funções de Contacto
Route::apiResource('funcoes-contacto', FuncaoContactoController::class);

// Rotas de Países
Route::apiResource('paises', App\Http\Controllers\Api\PaisController::class);

// Rotas de Contactos
Route::apiResource('contactos', ContactoController::class);
Route::get('contactos-statistics', [ContactoController::class, 'statistics']);

// Rotas de Artigos
Route::apiResource('artigos', ArtigoController::class);

// Rotas de Propostas
Route::apiResource('propostas', App\Http\Controllers\Api\PropostaController::class);
Route::post('propostas/{proposta}/converter-encomenda', [App\Http\Controllers\Api\PropostaController::class, 'converterParaEncomenda']);
Route::get('propostas/{proposta}/pdf', [App\Http\Controllers\Api\PropostaController::class, 'generatePdf']);

// Rotas de Encomendas
Route::apiResource('encomendas', App\Http\Controllers\Api\EncomendaController::class);
Route::post('encomendas/criar-de-proposta', [App\Http\Controllers\Api\EncomendaController::class, 'criarDeProposta']);
Route::post('encomendas/{encomenda}/converter-fornecedor', [App\Http\Controllers\Api\EncomendaController::class, 'converterParaFornecedor']);
Route::get('encomendas/{encomenda}/debug-agrupamento', [App\Http\Controllers\Api\EncomendaController::class, 'debugAgrupamento']);
Route::get('encomendas/{encomenda}/pdf', [App\Http\Controllers\Api\EncomendaController::class, 'gerarPdf']);
Route::get('encomendas/{encomenda}/debug-html', [App\Http\Controllers\Api\EncomendaController::class, 'debugHtml']);

// Rotas de Faturas de Fornecedor
Route::apiResource('faturas-fornecedor', App\Http\Controllers\FaturaFornecedorController::class);
Route::get('faturas-fornecedor-estatisticas', [App\Http\Controllers\FaturaFornecedorController::class, 'estatisticas']);
Route::post('faturas-fornecedor/{id}/marcar-como-paga', [App\Http\Controllers\FaturaFornecedorController::class, 'marcarComoPaga']);
Route::get('faturas-fornecedor/{id}/download-documento', [App\Http\Controllers\FaturaFornecedorController::class, 'downloadDocumento']);
Route::get('faturas-fornecedor/{id}/download-comprovativo', [App\Http\Controllers\FaturaFornecedorController::class, 'downloadComprovativo']);
Route::get('faturas-fornecedor-fornecedores', [App\Http\Controllers\FaturaFornecedorController::class, 'fornecedores']);
Route::get('faturas-fornecedor-encomendas', [App\Http\Controllers\FaturaFornecedorController::class, 'encomendasFornecedor']);

// Rotas de Utilizadores
Route::apiResource('utilizadores', App\Http\Controllers\Api\UserController::class);
Route::get('utilizadores-estatisticas', [App\Http\Controllers\Api\UserController::class, 'estatisticas']);
Route::get('utilizadores-grupos-permissoes', [App\Http\Controllers\Api\UserController::class, 'gruposPermissoes']);
Route::patch('utilizadores/{id}/estado', [App\Http\Controllers\Api\UserController::class, 'alterarEstado']);

// Rotas de Grupos de Permissões
Route::apiResource('grupos-permissoes', App\Http\Controllers\Api\GrupoPermissoesController::class);

// Rotas de Roles e Permissões (Spatie Permission)
Route::apiResource('roles', App\Http\Controllers\RolesController::class);
Route::get('roles-stats', [App\Http\Controllers\RolesController::class, 'stats']);
Route::get('permissions', [App\Http\Controllers\RolesController::class, 'permissions']);

// Rotas de Logs (Activity Log)
Route::get('logs', [App\Http\Controllers\LogsController::class, 'index']);
Route::get('logs-stats', [App\Http\Controllers\LogsController::class, 'stats']);
Route::get('logs-filters', [App\Http\Controllers\LogsController::class, 'filters']);

// Rotas de Empresa
Route::get('empresa', [App\Http\Controllers\Api\EmpresaController::class, 'show']);
Route::put('empresa', [App\Http\Controllers\Api\EmpresaController::class, 'update']);
Route::post('empresa/logotipo', [App\Http\Controllers\Api\EmpresaController::class, 'uploadLogotipo']);
Route::delete('empresa/logotipo', [App\Http\Controllers\Api\EmpresaController::class, 'removerLogotipo']);

// Rotas de Calendário
Route::apiResource('calendario', App\Http\Controllers\Api\CalendarioController::class);
Route::get('calendario-opcoes', [App\Http\Controllers\Api\CalendarioController::class, 'opcoes']);
Route::patch('calendario/{id}/mover', [App\Http\Controllers\Api\CalendarioController::class, 'mover']);

// Rotas de Configurações do Calendário
Route::apiResource('calendario-tipos', App\Http\Controllers\Api\CalendarioTipoController::class);
Route::apiResource('calendario-acoes', App\Http\Controllers\Api\CalendarioAcaoController::class);

// Rotas auxiliares
Route::get('entidades/{entidade}/contactos', function ($entidadeId) {
    return response()->json(
        \App\Models\Contacto::with(['entidade', 'funcaoContacto'])
            ->where('entidade_id', $entidadeId)
            ->get()
    );
});