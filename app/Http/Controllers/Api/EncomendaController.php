<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Encomenda;
use App\Models\EncomendaLinha;
use App\Models\Proposta;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class EncomendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Encomenda::with(['cliente', 'fornecedor', 'linhas.artigo', 'proposta']);

            // Filtros
            if ($request->has('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->has('tipo')) {
                $query->where('tipo', $request->tipo);
            }

            if ($request->has('cliente_id')) {
                $query->where('cliente_id', $request->cliente_id);
            }

            if ($request->has('fornecedor_id')) {
                $query->where('fornecedor_id', $request->fornecedor_id);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('numero', 'like', "%{$search}%")
                      ->orWhereHas('cliente', function($clienteQuery) use ($search) {
                          $clienteQuery->where('nome', 'like', "%{$search}%");
                      })
                      ->orWhereHas('fornecedor', function($fornecedorQuery) use ($search) {
                          $fornecedorQuery->where('nome', 'like', "%{$search}%");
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
            $encomendas = $query->paginate($perPage);

            return response()->json($encomendas);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar encomendas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        Log::info('EncomendaController.store chamado', [
            'request_data' => $request->all()
        ]);

        try {
            $validatedData = $request->validate([
                'cliente_id' => 'required|exists:entidades,id',
                'data_proposta' => 'required|date',
                'validade' => 'nullable|date|after:data_proposta',
                'observacoes' => 'nullable|string',
                'proposta_id' => 'nullable|exists:propostas,id',
                'tipo' => 'nullable|in:normal,fornecedor',
                'fornecedor_id' => 'nullable|exists:entidades,id',
                'estado' => 'nullable|in:rascunho,fechado',
                'linhas' => 'required|array|min:1',
                'linhas.*.artigo_id' => 'required|exists:artigos,id',
                'linhas.*.fornecedor_id' => 'nullable|exists:entidades,id',
                'linhas.*.quantidade' => 'required|numeric|min:0.01',
                'linhas.*.preco_unitario' => 'required|numeric|min:0',
                'linhas.*.desconto_percentagem' => 'nullable|numeric|min:0|max:100',
                'linhas.*.observacoes' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Determinar tipo da encomenda
            $tipo = $validatedData['tipo'] ?? 'normal';
            
            // Gerar número automático baseado no tipo
            if ($tipo === 'fornecedor') {
                $numero = Encomenda::gerarProximoNumeroFornecedor();
            } else {
                $numero = Encomenda::gerarProximoNumero();
            }

            // Definir validade padrão (30 dias) se não especificada
            if (!isset($validatedData['validade'])) {
                $validatedData['validade'] = Carbon::parse($validatedData['data_proposta'])->addDays(30);
            }

            // Criar encomenda
            $encomenda = Encomenda::create([
                'numero' => $numero,
                'data_proposta' => $validatedData['data_proposta'],
                'cliente_id' => $validatedData['cliente_id'],
                'validade' => $validatedData['validade'],
                'observacoes' => $validatedData['observacoes'] ?? null,
                'proposta_id' => $validatedData['proposta_id'] ?? null,
                'tipo' => $tipo,
                'fornecedor_id' => $validatedData['fornecedor_id'] ?? null,
                'estado' => $validatedData['estado'] ?? 'rascunho'
            ]);

            // Criar linhas
            foreach ($validatedData['linhas'] as $linhaData) {
                EncomendaLinha::create([
                    'encomenda_id' => $encomenda->id,
                    'artigo_id' => $linhaData['artigo_id'],
                    'fornecedor_id' => $linhaData['fornecedor_id'] ?? null,
                    'quantidade' => $linhaData['quantidade'],
                    'preco_unitario' => $linhaData['preco_unitario'],
                    'desconto_percentagem' => $linhaData['desconto_percentagem'] ?? 0,
                    'observacoes' => $linhaData['observacoes'] ?? null
                ]);
            }

            // Recalcular total
            $encomenda->recalcularTotal();

            DB::commit();

            $encomenda->load(['cliente', 'fornecedor', 'linhas.artigo', 'proposta']);

            Log::info('Encomenda criada com sucesso', ['encomenda_id' => $encomenda->id]);

            return response()->json([
                'message' => 'Encomenda criada com sucesso',
                'data' => $encomenda
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            Log::warning('Erro de validação ao criar encomenda', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao criar encomenda', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'message' => 'Erro interno do servidor',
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
            $encomenda = Encomenda::with(['cliente', 'fornecedor', 'linhas.artigo', 'proposta'])->findOrFail($id);

            return response()->json([
                'data' => $encomenda
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Encomenda não encontrada',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $encomenda = Encomenda::findOrFail($id);

            $validatedData = $request->validate([
                'cliente_id' => 'sometimes|required|exists:entidades,id',
                'data_proposta' => 'sometimes|required|date',
                'validade' => 'nullable|date|after:data_proposta',
                'observacoes' => 'nullable|string',
                'estado' => 'sometimes|required|in:rascunho,fechado',
                'fornecedor_id' => 'nullable|exists:entidades,id',
                'linhas' => 'sometimes|required|array|min:1',
                'linhas.*.id' => 'nullable|exists:encomenda_linhas,id',
                'linhas.*.artigo_id' => 'required|exists:artigos,id',
                'linhas.*.fornecedor_id' => 'nullable|exists:entidades,id',
                'linhas.*.quantidade' => 'required|numeric|min:0.01',
                'linhas.*.preco_unitario' => 'required|numeric|min:0',
                'linhas.*.desconto_percentagem' => 'nullable|numeric|min:0|max:100',
                'linhas.*.observacoes' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Atualizar dados da encomenda
            $encomenda->update([
                'cliente_id' => $validatedData['cliente_id'] ?? $encomenda->cliente_id,
                'data_proposta' => $validatedData['data_proposta'] ?? $encomenda->data_proposta,
                'validade' => $validatedData['validade'] ?? $encomenda->validade,
                'observacoes' => $validatedData['observacoes'] ?? $encomenda->observacoes,
                'estado' => $validatedData['estado'] ?? $encomenda->estado,
                'fornecedor_id' => $validatedData['fornecedor_id'] ?? $encomenda->fornecedor_id
            ]);

            // Atualizar data_proposta quando estado muda para fechado
            if (isset($validatedData['estado']) && $validatedData['estado'] === 'fechado' && $encomenda->estado !== 'fechado') {
                $encomenda->data_proposta = now()->toDateString();
                $encomenda->save();
            }

            // Atualizar linhas se fornecidas
            if (isset($validatedData['linhas'])) {
                $linhasIds = collect($validatedData['linhas'])->pluck('id')->filter();
                
                // Deletar linhas não incluídas na atualização
                $encomenda->linhas()->whereNotIn('id', $linhasIds)->delete();

                foreach ($validatedData['linhas'] as $linhaData) {
                    if (isset($linhaData['id'])) {
                        // Atualizar linha existente
                        $linha = EncomendaLinha::find($linhaData['id']);
                        if ($linha) {
                            $linha->update([
                                'artigo_id' => $linhaData['artigo_id'],
                                'fornecedor_id' => $linhaData['fornecedor_id'] ?? null,
                                'quantidade' => $linhaData['quantidade'],
                                'preco_unitario' => $linhaData['preco_unitario'],
                                'desconto_percentagem' => $linhaData['desconto_percentagem'] ?? 0,
                                'observacoes' => $linhaData['observacoes'] ?? null
                            ]);
                        }
                    } else {
                        // Criar nova linha
                        EncomendaLinha::create([
                            'encomenda_id' => $encomenda->id,
                            'artigo_id' => $linhaData['artigo_id'],
                            'fornecedor_id' => $linhaData['fornecedor_id'] ?? null,
                            'quantidade' => $linhaData['quantidade'],
                            'preco_unitario' => $linhaData['preco_unitario'],
                            'desconto_percentagem' => $linhaData['desconto_percentagem'] ?? 0,
                            'observacoes' => $linhaData['observacoes'] ?? null
                        ]);
                    }
                }
            }

            // Recalcular total
            $encomenda->recalcularTotal();

            DB::commit();

            $encomenda->load(['cliente', 'fornecedor', 'linhas.artigo', 'proposta']);

            return response()->json([
                'message' => 'Encomenda atualizada com sucesso',
                'data' => $encomenda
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
                'message' => 'Erro ao atualizar encomenda',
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
            $encomenda = Encomenda::findOrFail($id);

            if ($encomenda->estado === 'fechado') {
                return response()->json([
                    'message' => 'Não é possível deletar uma encomenda fechada'
                ], 400);
            }

            $encomenda->delete();

            return response()->json([
                'message' => 'Encomenda deletada com sucesso'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao deletar encomenda',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar encomenda a partir de uma proposta
     */
    public function criarDeProposta(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'proposta_id' => 'required|exists:propostas,id',
                'data_proposta' => 'nullable|date',
                'validade' => 'nullable|date'
            ]);

            $proposta = Proposta::with('linhas.artigo')->findOrFail($validatedData['proposta_id']);

            if ($proposta->estado !== 'fechado') {
                return response()->json([
                    'message' => 'A proposta deve estar fechada para criar uma encomenda'
                ], 400);
            }

            DB::beginTransaction();

            // Criar encomenda
            $encomenda = Encomenda::create([
                'numero' => Encomenda::gerarProximoNumero(),
                'data_proposta' => $validatedData['data_proposta'] ?? now()->toDateString(),
                'cliente_id' => $proposta->cliente_id,
                'validade' => $validatedData['validade'] ?? Carbon::parse($proposta->validade)->addDays(30),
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

            $encomenda->load(['cliente', 'linhas.artigo', 'proposta']);

            return response()->json([
                'message' => 'Encomenda criada com sucesso a partir da proposta',
                'data' => $encomenda
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao criar encomenda a partir da proposta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Converter encomenda para encomendas de fornecedor
     */
    public function converterParaFornecedor(string $id): JsonResponse
    {
        try {
            $encomenda = Encomenda::with(['linhas.fornecedor', 'linhas.artigo', 'cliente'])->findOrFail($id);

            Log::info('🔄 Conversão para encomendas de fornecedor iniciada', [
                'encomenda_id' => $encomenda->id,
                'numero' => $encomenda->numero,
                'estado' => $encomenda->estado,
                'tipo' => $encomenda->tipo,
                'total_linhas' => $encomenda->linhas->count(),
                'linhas_com_fornecedor' => $encomenda->linhas->where('fornecedor_id', '!=', null)->count()
            ]);

            $encomendasFornecedor = $encomenda->criarEncomendasFornecedor();

            Log::info('✅ Conversão concluída com sucesso', [
                'encomenda_original' => $encomenda->numero,
                'total_criadas' => count($encomendasFornecedor),
                'numeros_criados' => collect($encomendasFornecedor)->pluck('numero')->toArray()
            ]);

            return response()->json([
                'message' => 'Encomendas de fornecedor criadas com sucesso',
                'data' => $encomendasFornecedor,
                'total_criadas' => count($encomendasFornecedor)
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Erro na conversão para encomendas de fornecedor', [
                'encomenda_id' => $id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Erro ao converter para encomendas de fornecedor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Debug: Analisar agrupamento de fornecedores de uma encomenda
     */
    public function debugAgrupamento(string $id): JsonResponse
    {
        try {
            $encomenda = Encomenda::with(['linhas.fornecedor', 'linhas.artigo', 'cliente'])->findOrFail($id);

            $linhasPorFornecedor = $encomenda->linhas
                ->filter(fn($linha) => $linha->fornecedor_id !== null)
                ->groupBy('fornecedor_id');

            $debug = [
                'encomenda' => [
                    'id' => $encomenda->id,
                    'numero' => $encomenda->numero,
                    'estado' => $encomenda->estado,
                    'tipo' => $encomenda->tipo
                ],
                'total_linhas' => $encomenda->linhas->count(),
                'linhas_com_fornecedor' => $encomenda->linhas->where('fornecedor_id', '!=', null)->count(),
                'grupos_fornecedor' => $linhasPorFornecedor->count(),
                'detalhes_grupos' => []
            ];

            foreach ($linhasPorFornecedor as $fornecedorId => $linhas) {
                $debug['detalhes_grupos'][] = [
                    'fornecedor_id' => $fornecedorId,
                    'fornecedor_nome' => $linhas->first()->fornecedor?->nome ?? 'Desconhecido',
                    'total_linhas' => $linhas->count(),
                    'artigos' => $linhas->map(function($linha) {
                        return [
                            'id' => $linha->artigo_id,
                            'nome' => $linha->artigo?->nome ?? 'Desconhecido',
                            'quantidade' => $linha->quantidade
                        ];
                    })->toArray()
                ];
            }

            return response()->json($debug);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao analisar agrupamento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gerar PDF da encomenda
     */
    public function gerarPdf(Request $request, $id)
    {
        try {
            // Carregar encomenda com relacionamentos
            $encomenda = Encomenda::with(['cliente', 'fornecedor', 'linhas.artigo'])->findOrFail($id);
            
            // Buscar dados da empresa
            $empresa = Empresa::first();
            
            // Calcular subtotal e totais
            $subtotal = $encomenda->linhas->sum('total');
            $descontoGeral = $encomenda->desconto_geral ?? 0;
            $valorDesconto = ($subtotal * $descontoGeral) / 100;
            $totalSemIva = $subtotal - $valorDesconto;
            $iva = $encomenda->iva ?? 23;
            $valorIva = ($totalSemIva * $iva) / 100;
            $totalComIva = $totalSemIva + $valorIva;
            
            // Dados para o template
            $data = [
                'encomenda' => $encomenda,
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
            
            // Gerar PDF usando template profissional
            $pdf = Pdf::loadView('pdf.encomenda-profissional', $data);
            $pdf->setPaper('A4', 'portrait');
            
            // Nome do arquivo
            $numeroLimpo = str_replace(['/', '\\'], '_', $encomenda->numero ?? 'N_A');
            $filename = "encomenda_{$numeroLimpo}.pdf";
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('Erro ao gerar PDF da encomenda: ' . $e->getMessage());
            Log::error('Arquivo: ' . $e->getFile());
            Log::error('Linha: ' . $e->getLine());
            
            return response()->json([
                'error' => 'Erro ao gerar PDF: ' . $e->getMessage(),
                'line' => $e->getLine(),
                'file' => basename($e->getFile())
            ], 500);
        }
    }

    /**
     * Debug - Visualizar dados da encomenda para PDF
     */
    public function debugHtml(string $id)
    {
        try {
            $encomenda = Encomenda::with(['cliente', 'fornecedor', 'linhas.artigo', 'linhas.fornecedor', 'proposta'])
                ->findOrFail($id);

            return response()->json([
                'encomenda_id' => $encomenda->id,
                'numero' => $encomenda->numero,
                'data_proposta' => $encomenda->data_proposta,
                'validade' => $encomenda->validade,
                'estado' => $encomenda->estado,
                'tipo' => $encomenda->tipo,
                'valor_total' => $encomenda->valor_total,
                'cliente' => $encomenda->cliente ? [
                    'id' => $encomenda->cliente->id,
                    'nome' => $encomenda->cliente->nome,
                ] : null,
                'fornecedor' => $encomenda->fornecedor ? [
                    'id' => $encomenda->fornecedor->id,
                    'nome' => $encomenda->fornecedor->nome,
                ] : null,
                'linhas_count' => $encomenda->linhas->count(),
                'linhas' => $encomenda->linhas->map(function($linha) {
                    return [
                        'id' => $linha->id,
                        'artigo_id' => $linha->artigo_id,
                        'artigo_nome' => $linha->artigo?->nome ?? 'NULL',
                        'artigo_referencia' => $linha->artigo?->referencia ?? 'NULL',
                        'quantidade' => $linha->quantidade,
                        'preco_unitario' => $linha->preco_unitario,
                        'subtotal' => $linha->subtotal,
                        'total' => $linha->total,
                    ];
                })->toArray()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(), 
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }
}
