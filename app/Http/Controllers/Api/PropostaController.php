<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proposta;
use App\Models\PropostaLinha;
use App\Models\Encomenda;
use App\Models\EncomendaLinha;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PropostaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Proposta::with(['cliente', 'linhas.artigo', 'encomenda']);

            // Filtros
            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('cliente_id')) {
                $query->where('cliente_id', $request->cliente_id);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('numero', 'like', "%{$search}%")
                      ->orWhereHas('cliente', function($clienteQuery) use ($search) {
                          $clienteQuery->where('nome', 'like', "%{$search}%");
                      });
                });
            }

            // Filtro por data
            if ($request->has('data_inicio')) {
                $query->where('data_proposta', '>=', $request->data_inicio);
            }

            if ($request->has('data_fim')) {
                $query->where('data_proposta', '<=', $request->data_fim);
            }

            // Ordenação
            $sortBy = $request->get('sort_by', 'data_proposta');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Paginação
            $perPage = $request->get('per_page', 15);
            $propostas = $query->paginate($perPage);

            return response()->json($propostas);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar propostas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        Log::info('PropostaController.store chamado', [
            'request_data' => $request->all()
        ]);

        try {
            $validatedData = $request->validate([
                'cliente_id' => 'required|exists:entidades,id',
                'data_proposta' => 'required|date',
                'validade' => 'nullable|date|after:data_proposta',
                'observacoes' => 'nullable|string',
                'estado' => 'nullable|in:rascunho,fechado',
                'linhas' => 'required|array|min:1',
                'linhas.*.artigo_id' => 'required|exists:artigos,id',
                'linhas.*.quantidade' => 'required|integer|min:1',
                'linhas.*.preco_unitario' => 'required|numeric|min:0',
                'linhas.*.desconto_percentagem' => 'nullable|integer|min:0|max:100',
                'linhas.*.observacoes' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Gerar número automático
            $numero = Proposta::gerarProximoNumero();

            // Definir validade padrão (30 dias)
            if (!$validatedData['validade']) {
                $validatedData['validade'] = Carbon::parse($validatedData['data_proposta'])->addDays(30);
            }

            // Criar proposta
            $proposta = Proposta::create([
                'numero' => $numero,
                'data_proposta' => $validatedData['data_proposta'],
                'cliente_id' => $validatedData['cliente_id'],
                'validade' => $validatedData['validade'],
                'observacoes' => $validatedData['observacoes'] ?? null,
                'estado' => $validatedData['estado'] ?? 'rascunho'
            ]);

            // Criar linhas
            foreach ($validatedData['linhas'] as $linhaData) {
                PropostaLinha::create([
                    'proposta_id' => $proposta->id,
                    'artigo_id' => $linhaData['artigo_id'],
                    'quantidade' => $linhaData['quantidade'],
                    'preco_unitario' => $linhaData['preco_unitario'],
                    'desconto_percentagem' => $linhaData['desconto_percentagem'] ?? 0,
                    'observacoes' => $linhaData['observacoes'] ?? null
                ]);
            }

            // Recalcular total
            $proposta->recalcularTotal();

            DB::commit();

            $proposta->load(['cliente', 'linhas.artigo']);

            Log::info('Proposta criada com sucesso', ['proposta_id' => $proposta->id]);

            return response()->json([
                'message' => 'Proposta criada com sucesso',
                'data' => $proposta
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Erro de validação ao criar proposta', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao criar proposta', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro ao criar proposta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $proposta = Proposta::with(['cliente', 'linhas.artigo', 'encomenda'])->findOrFail($id);
            return response()->json([
                'data' => $proposta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Proposta não encontrada'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $proposta = Proposta::findOrFail($id);

            $validatedData = $request->validate([
                'cliente_id' => 'sometimes|exists:entidades,id',
                'data_proposta' => 'sometimes|date',
                'validade' => 'nullable|date',
                'observacoes' => 'nullable|string',
                'estado' => 'sometimes|in:rascunho,fechado',
                'linhas' => 'sometimes|array',
                'linhas.*.artigo_id' => 'required_with:linhas|exists:artigos,id',
                'linhas.*.quantidade' => 'required_with:linhas|integer|min:1',
                'linhas.*.preco_unitario' => 'required_with:linhas|numeric|min:0',
                'linhas.*.desconto_percentagem' => 'nullable|integer|min:0|max:100',
                'linhas.*.observacoes' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Atualizar proposta
            $proposta->update($validatedData);

            // Atualizar linhas se fornecidas
            if (isset($validatedData['linhas'])) {
                // Remover linhas existentes
                $proposta->linhas()->delete();

                // Criar novas linhas
                foreach ($validatedData['linhas'] as $linhaData) {
                    PropostaLinha::create([
                        'proposta_id' => $proposta->id,
                        'artigo_id' => $linhaData['artigo_id'],
                        'quantidade' => $linhaData['quantidade'],
                        'preco_unitario' => $linhaData['preco_unitario'],
                        'desconto_percentagem' => $linhaData['desconto_percentagem'] ?? 0,
                        'observacoes' => $linhaData['observacoes'] ?? null
                    ]);
                }

                // Recalcular total
                $proposta->recalcularTotal();
            }

            DB::commit();

            $proposta->load(['cliente', 'linhas.artigo']);

            return response()->json([
                'message' => 'Proposta atualizada com sucesso',
                'data' => $proposta
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao atualizar proposta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $proposta = Proposta::findOrFail($id);
            
            // Não permitir deletar propostas fechadas
            if ($proposta->estado === 'fechado') {
                return response()->json([
                    'message' => 'Não é possível eliminar propostas fechadas'
                ], 400);
            }

            $proposta->delete();

            return response()->json([
                'message' => 'Proposta eliminada com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao eliminar proposta'
            ], 500);
        }
    }

    /**
     * Converter proposta em encomenda
     */
    public function converterParaEncomenda(string $id): JsonResponse
    {
        try {
            $proposta = Proposta::with(['cliente', 'linhas.artigo'])->findOrFail($id);

            if ($proposta->estado !== 'fechado') {
                return response()->json([
                    'message' => 'Apenas propostas fechadas podem ser convertidas em encomendas'
                ], 400);
            }

            // Verificar se já existe uma encomenda para esta proposta
            $encomendaExistente = Encomenda::where('proposta_id', $proposta->id)->first();
            if ($encomendaExistente) {
                return response()->json([
                    'message' => 'Já existe uma encomenda para esta proposta',
                    'data' => $encomendaExistente->load(['cliente', 'linhas.artigo'])
                ], 200);
            }

            DB::beginTransaction();

            // Criar encomenda
            $encomenda = Encomenda::create([
                'numero' => Encomenda::gerarProximoNumero(),
                'data_proposta' => now()->toDateString(),
                'cliente_id' => $proposta->cliente_id,
                'validade' => Carbon::parse($proposta->validade)->addDays(30),
                'observacoes' => "Encomenda criada a partir da proposta {$proposta->numero}",
                'proposta_id' => $proposta->id,
                'tipo' => 'normal',
                'estado' => 'rascunho'
            ]);

            // Copiar linhas da proposta
            foreach ($proposta->linhas as $propostaLinha) {
                EncomendaLinha::create([
                    'encomenda_id' => $encomenda->id,
                    'artigo_id' => $propostaLinha->artigo_id,
                    'quantidade' => $propostaLinha->quantidade,
                    'preco_unitario' => $propostaLinha->preco_unitario,
                    'desconto_percentagem' => $propostaLinha->desconto_percentagem,
                    'desconto_valor' => $propostaLinha->desconto_valor,
                    'subtotal' => $propostaLinha->subtotal,
                    'iva_percentagem' => $propostaLinha->iva_percentagem,
                    'iva_valor' => $propostaLinha->iva_valor,
                    'total' => $propostaLinha->total,
                    'observacoes' => $propostaLinha->observacoes
                ]);
            }

            // Recalcular total
            $encomenda->recalcularTotal();

            DB::commit();

            $encomenda->load(['cliente', 'linhas.artigo']);

            return response()->json([
                'message' => 'Proposta convertida em encomenda com sucesso',
                'data' => $encomenda
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao converter proposta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gerar PDF da proposta
     */
    public function generatePdf(Proposta $proposta)
    {
        try {
            Log::info('=== GERAÇÃO PDF - INÍCIO ===');
            Log::info('Proposta ID: ' . $proposta->id);
            Log::info('Proposta Número: ' . $proposta->numero);
            
            // Carregar relacionamentos necessários
            $proposta->load(['cliente', 'linhas.artigo']);
            
            // Buscar dados da empresa
            $empresa = Empresa::first();
            
            // Calcular subtotal e totais
            $subtotal = $proposta->linhas->sum('total');
            $descontoGeral = $proposta->desconto_geral ?? 0;
            $valorDesconto = ($subtotal * $descontoGeral) / 100;
            $totalSemIva = $subtotal - $valorDesconto;
            $iva = $proposta->iva ?? 23;
            $valorIva = ($totalSemIva * $iva) / 100;
            $totalComIva = $totalSemIva + $valorIva;
            
            // Dados para o template
            $data = [
                'proposta' => $proposta,
                'empresa' => $empresa,
                'subtotal' => $subtotal,
                'descontoGeral' => $descontoGeral,
                'valorDesconto' => $valorDesconto,
                'totalSemIva' => $totalSemIva,
                'iva' => $iva,
                'valorIva' => $valorIva,
                'totalComIva' => $totalComIva,
                'dataEmissao' => now()->format('d/m/Y')
            ];
            
            Log::info('Dados preparados para o template');
            
            // Gerar PDF usando template Blade simples
            $pdf = Pdf::loadView('pdf.proposta-simples', $data);
            $pdf->setPaper('A4', 'portrait');
            
            // Nome do arquivo
            $numeroLimpo = preg_replace('/[^A-Za-z0-9\-]/', '_', $proposta->numero);
            $filename = "proposta-{$numeroLimpo}.pdf";
            
            Log::info('PDF gerado com sucesso: ' . $filename);
            
            // Retornar o PDF para download
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('=== ERRO GERAÇÃO PDF ===');
            Log::error('Mensagem: ' . $e->getMessage());
            Log::error('Arquivo: ' . $e->getFile());
            Log::error('Linha: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'message' => 'Erro ao gerar PDF',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ], 500);
        }
    }
}
