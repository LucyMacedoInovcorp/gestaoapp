<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Encomenda extends Model
{
    use HasFactory;

    protected $table = 'encomendas';

    protected $fillable = [
        'numero',
        'data_proposta',
        'cliente_id',
        'validade',
        'valor_total',
        'estado',
        'observacoes',
        'proposta_id',
        'tipo',
        'fornecedor_id'
    ];

    protected $casts = [
        'data_proposta' => 'date',
        'validade' => 'date',
        'valor_total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = [
        'valor_total_formatado',
        'dias_para_vencimento',
        'vencida'
    ];

    /**
     * Relacionamento com Entidade (Cliente)
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Entidade::class, 'cliente_id');
    }

    /**
     * Relacionamento com Entidade (Fornecedor) - para encomendas tipo fornecedor
     */
    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }

    /**
     * Relacionamento com a Proposta de origem (se criada a partir de proposta)
     */
    public function proposta(): BelongsTo
    {
        return $this->belongsTo(Proposta::class, 'proposta_id');
    }

    /**
     * Relacionamento com as linhas da encomenda
     */
    public function linhas(): HasMany
    {
        return $this->hasMany(EncomendaLinha::class);
    }

    /**
     * Scope para encomendas fechadas
     */
    public function scopeFechadas($query)
    {
        return $query->where('estado', 'fechado');
    }

    /**
     * Scope para encomendas em rascunho
     */
    public function scopeRascunho($query)
    {
        return $query->where('estado', 'rascunho');
    }

    /**
     * Scope para encomendas normais (não de fornecedor)
     */
    public function scopeNormais($query)
    {
        return $query->where('tipo', 'normal');
    }

    /**
     * Scope para encomendas de fornecedor
     */
    public function scopeFornecedor($query)
    {
        return $query->where('tipo', 'fornecedor');
    }

    /**
     * Scope para encomendas vencidas
     */
    public function scopeVencidas($query)
    {
        return $query->where('validade', '<', now()->toDateString());
    }

    /**
     * Accessor para valor total formatado
     */
    public function getValorTotalFormatadoAttribute(): string
    {
        return '€ ' . number_format($this->valor_total ?? 0, 2, ',', '.');
    }

    /**
     * Accessor para dias para vencimento
     */
    public function getDiasParaVencimentoAttribute(): ?int
    {
        if (!$this->validade) {
            return null;
        }
        return Carbon::parse($this->validade)->diffInDays(now(), false);
    }

    /**
     * Accessor para verificar se está vencida
     */
    public function getVencidaAttribute(): bool
    {
        if (!$this->validade) {
            return false;
        }
        return Carbon::parse($this->validade)->isPast();
    }

    /**
     * Gerar próximo número da encomenda
     */
    public static function gerarProximoNumero(): string
    {
        $ano = now()->year;
        $ultimaEncomenda = self::where('numero', 'like', "E{$ano}%")
            ->orderBy('numero', 'desc')
            ->first();

        if (!$ultimaEncomenda) {
            return "E{$ano}/0001";
        }

        // Extrair o número sequencial
        $partes = explode('/', $ultimaEncomenda->numero);
        $sequencial = (int) end($partes);
        
        return "E{$ano}/" . str_pad($sequencial + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Gerar próximo número da encomenda para fornecedor
     */
    public static function gerarProximoNumeroFornecedor(): string
    {
        $ano = now()->year;
        $ultimaEncomenda = self::where('numero', 'like', "EF{$ano}%")
            ->orderBy('numero', 'desc')
            ->first();

        if (!$ultimaEncomenda) {
            return "EF{$ano}/0001";
        }

        // Extrair o número sequencial
        $partes = explode('/', $ultimaEncomenda->numero);
        $sequencial = (int) end($partes);
        
        return "EF{$ano}/" . str_pad($sequencial + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Recalcular valor total baseado nas linhas
     */
    public function recalcularTotal(): void
    {
        $this->valor_total = $this->linhas()->sum('total');
        $this->save();
    }

    /**
     * Criar encomendas de fornecedor a partir desta encomenda
     */
    public function criarEncomendasFornecedor(): array
    {
        if ($this->estado !== 'fechado') {
            throw new \Exception('A encomenda deve estar fechada para criar encomendas de fornecedor.');
        }

        if ($this->tipo !== 'normal') {
            throw new \Exception('Apenas encomendas do tipo "normal" podem ser convertidas para encomendas de fornecedor.');
        }

        return DB::transaction(function () {
            $encomendasCriadas = [];
            
            // Agrupar linhas por fornecedor
            $linhasPorFornecedor = $this->linhas()
                ->with('fornecedor')
                ->get()
                ->filter(fn($linha) => $linha->fornecedor_id !== null)
                ->groupBy('fornecedor_id');

            Log::info('🔄 Iniciando conversão para encomendas de fornecedor', [
                'encomenda_id' => $this->id,
                'numero' => $this->numero,
                'grupos_fornecedores' => $linhasPorFornecedor->keys()->toArray()
            ]);

            if ($linhasPorFornecedor->isEmpty()) {
                throw new \Exception('A encomenda não possui linhas com fornecedores associados.');
            }

        foreach ($linhasPorFornecedor as $fornecedorId => $linhas) {
            if (!$fornecedorId) {
                continue; // Pular linhas sem fornecedor
            }

            // Gerar número sequencial antes da criação
            $numeroEncomenda = self::gerarProximoNumeroFornecedor();

            // Criar encomenda para este fornecedor
            $encomendaFornecedor = self::create([
                'numero' => $numeroEncomenda,
                'data_proposta' => now()->toDateString(),
                'cliente_id' => $this->cliente_id,
                'validade' => $this->validade,
                'valor_total' => 0,
                'estado' => 'rascunho',
                'observacoes' => "Encomenda gerada automaticamente da encomenda {$this->numero}",
                'tipo' => 'fornecedor',
                'fornecedor_id' => $fornecedorId
            ]);

            // Copiar linhas para a nova encomenda
            foreach ($linhas as $linha) {
                EncomendaLinha::create([
                    'encomenda_id' => $encomendaFornecedor->id,
                    'artigo_id' => $linha->artigo_id,
                    'fornecedor_id' => $linha->fornecedor_id,
                    'quantidade' => $linha->quantidade,
                    'preco_unitario' => $linha->preco_unitario,
                    'desconto_percentagem' => $linha->desconto_percentagem,
                    'desconto_valor' => $linha->desconto_valor,
                    'subtotal' => $linha->subtotal,
                    'iva_percentagem' => $linha->iva_percentagem,
                    'iva_valor' => $linha->iva_valor,
                    'total' => $linha->total,
                    'observacoes' => $linha->observacoes
                ]);
            }

            // Recalcular total
            $encomendaFornecedor->recalcularTotal();
            $encomendasCriadas[] = $encomendaFornecedor;
        }

            Log::info('🎉 Conversão finalizada:', [
                'encomenda_original' => $this->numero,
                'total_encomendas_criadas' => count($encomendasCriadas),
                'numeros_criados' => collect($encomendasCriadas)->pluck('numero')->toArray()
            ]);

            return $encomendasCriadas;
        });
    }
}
