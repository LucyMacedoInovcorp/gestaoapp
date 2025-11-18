<?php

namespace App\Http\Controllers;

use App\Models\FaturaFornecedor;
use App\Models\Entidade;
use App\Models\Encomenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class FaturaFornecedorController extends Controller
{
    /**
     * Lista todas as faturas de fornecedor
     */
    public function index(Request $request)
    {
        $query = FaturaFornecedor::with(['fornecedor', 'encomendaFornecedor']);

        // Filtros de pesquisa
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                  ->orWhereHas('fornecedor', function ($subQ) use ($search) {
                      $subQ->where('nome', 'like', "%{$search}%");
                  });
            });
        }

        // Filtro por estado
        if ($request->has('estado') && $request->estado) {
            $query->where('estado', $request->estado);
        }

        // Filtro por fornecedor
        if ($request->has('fornecedor_id') && $request->fornecedor_id) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }

        // Filtro por data de vencimento
        if ($request->has('vencimento_inicio') && $request->vencimento_inicio) {
            $query->where('data_vencimento', '>=', $request->vencimento_inicio);
        }

        if ($request->has('vencimento_fim') && $request->vencimento_fim) {
            $query->where('data_vencimento', '<=', $request->vencimento_fim);
        }

        // Ordenação
        $query->orderBy('data_vencimento', 'desc');

        $faturas = $query->paginate(15);

        return response()->json([
            'data' => $faturas->items(),
            'pagination' => [
                'current_page' => $faturas->currentPage(),
                'last_page' => $faturas->lastPage(),
                'per_page' => $faturas->perPage(),
                'total' => $faturas->total(),
            ]
        ]);
    }

    /**
     * Obtém estatísticas das faturas
     */
    public function estatisticas()
    {
        $estatisticas = FaturaFornecedor::calcularEstatisticas();
        return response()->json($estatisticas);
    }

    /**
     * Mostra uma fatura específica
     */
    public function show($id)
    {
        $fatura = FaturaFornecedor::with(['fornecedor', 'encomendaFornecedor'])
            ->findOrFail($id);

        return response()->json($fatura);
    }

    /**
     * Cria uma nova fatura de fornecedor
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data_fatura' => 'required|date',
            'data_vencimento' => 'required|date|after_or_equal:data_fatura',
            'fornecedor_id' => 'required|exists:entidades,id',
            'encomenda_fornecedor_id' => 'nullable|exists:encomendas,id',
            'valor_total' => 'required|numeric|min:0.01',
            'estado' => 'sometimes|in:pendente_pagamento,paga',
            'observacoes' => 'nullable|string',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $fatura = FaturaFornecedor::create($validator->validated());

        // Upload do documento se fornecido
        if ($request->hasFile('documento')) {
            $fatura->uploadDocumento($request->file('documento'));
        }

        $fatura->load(['fornecedor', 'encomendaFornecedor']);

        return response()->json($fatura, 201);
    }

    /**
     * Atualiza uma fatura existente
     */
    public function update(Request $request, $id)
    {
        $fatura = FaturaFornecedor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'data_fatura' => 'sometimes|required|date',
            'data_vencimento' => 'sometimes|required|date|after_or_equal:data_fatura',
            'fornecedor_id' => 'sometimes|required|exists:entidades,id',
            'encomenda_fornecedor_id' => 'nullable|exists:encomendas,id',
            'valor_total' => 'sometimes|required|numeric|min:0.01',
            'estado' => 'sometimes|in:pendente_pagamento,paga',
            'observacoes' => 'nullable|string',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
            'comprovativo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $fatura->update($validator->validated());

        // Upload do documento se fornecido
        if ($request->hasFile('documento')) {
            $fatura->uploadDocumento($request->file('documento'));
        }

        // Upload do comprovativo se fornecido
        if ($request->hasFile('comprovativo')) {
            $fatura->uploadComprovativo($request->file('comprovativo'));
        }

        $fatura->load(['fornecedor', 'encomendaFornecedor']);

        return response()->json($fatura);
    }

    /**
     * Remove uma fatura
     */
    public function destroy($id)
    {
        $fatura = FaturaFornecedor::findOrFail($id);
        $fatura->delete();

        return response()->json(['message' => 'Fatura removida com sucesso']);
    }

    /**
     * Marca uma fatura como paga
     */
    public function marcarComoPaga(Request $request, $id)
    {
        $fatura = FaturaFornecedor::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'comprovativo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        // Upload do comprovativo se fornecido
        if ($request->hasFile('comprovativo')) {
            $fatura->uploadComprovativo($request->file('comprovativo'));
        }

        $fatura->marcarComoPaga();

        // Enviar email de confirmação para o fornecedor (opcional)
        if ($fatura->fornecedor->email && $request->input('enviar_email', false)) {
            $this->enviarEmailConfirmacaoPagamento($fatura);
        }

        $fatura->load(['fornecedor', 'encomendaFornecedor']);

        return response()->json($fatura);
    }

    /**
     * Lista fornecedores para seleção
     */
    public function fornecedores()
    {
        $fornecedores = Entidade::whereJsonContains('tipo', 'fornecedor')
            ->whereIn('estado', ['ativo', 'inativo'])
            ->orderBy('nome')
            ->get(['id', 'nome', 'email']);

        return response()->json($fornecedores);
    }

    /**
     * Lista encomendas de fornecedor para seleção
     */
    public function encomendasFornecedor()
    {
        $encomendas = Encomenda::where('tipo', 'fornecedor')
            ->with('fornecedor:id,nome')
            ->orderBy('numero', 'desc')
            ->get(['id', 'numero', 'fornecedor_id', 'valor_total']);

        return response()->json($encomendas);
    }

    /**
     * Download do documento da fatura
     */
    public function downloadDocumento($id)
    {
        $fatura = FaturaFornecedor::findOrFail($id);

        if (!$fatura->documento_path) {
            return response()->json(['message' => 'Documento não encontrado'], 404);
        }

        if (!Storage::disk('public')->exists($fatura->documento_path)) {
            return response()->json(['message' => 'Arquivo não encontrado no servidor'], 404);
        }

        return response()->download(
            Storage::disk('public')->path($fatura->documento_path),
            $fatura->documento_nome ?? 'documento.pdf'
        );
    }

    /**
     * Download do comprovativo de pagamento
     */
    public function downloadComprovativo($id)
    {
        $fatura = FaturaFornecedor::findOrFail($id);

        if (!$fatura->comprovativo_path) {
            return response()->json(['message' => 'Comprovativo não encontrado'], 404);
        }

        if (!Storage::disk('public')->exists($fatura->comprovativo_path)) {
            return response()->json(['message' => 'Arquivo não encontrado no servidor'], 404);
        }

        return response()->download(
            Storage::disk('public')->path($fatura->comprovativo_path),
            $fatura->comprovativo_nome ?? 'comprovativo.pdf'
        );
    }

    /**
     * Envia email de confirmação de pagamento para o fornecedor
     */
    private function enviarEmailConfirmacaoPagamento(FaturaFornecedor $fatura)
    {
        try {
            Mail::send('emails.confirmacao-pagamento-fornecedor', [
                'fatura' => $fatura,
                'fornecedor' => $fatura->fornecedor,
            ], function ($message) use ($fatura) {
                $message->to($fatura->fornecedor->email, $fatura->fornecedor->nome)
                        ->subject("Comprovativo de Pagamento - Fatura {$fatura->numero}");
                
                // Anexar o comprovativo de pagamento se existir
                if ($fatura->comprovativo_path && Storage::disk('public')->exists($fatura->comprovativo_path)) {
                    $comprovantivoPath = Storage::disk('public')->path($fatura->comprovativo_path);
                    $extensao = pathinfo($fatura->comprovativo_path, PATHINFO_EXTENSION);
                    $message->attach($comprovantivoPath, [
                        'as' => 'Comprovativo_Pagamento_' . $fatura->numero . '.' . $extensao,
                    ]);
                }
            });
        } catch (\Exception $e) {
            // Log do erro, mas não falha a operação
            Log::error('Erro ao enviar email de confirmação de pagamento: ' . $e->getMessage());
        }
    }
}