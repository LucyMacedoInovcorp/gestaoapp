<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Proposta extends Model
{
    use HasFactory;

    protected $table = 'propostas';

    protected $fillable = [
        'numero',
        'data_proposta',
        'cliente_id',
        'validade',
        'valor_total',
        'estado',
        'observacoes'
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
     * Relacionamento com as linhas da proposta
     */
    public function linhas(): HasMany
    {
        return $this->hasMany(PropostaLinha::class);
    }

    /**
     * Relacionamento com encomendas (uma proposta pode ter uma ou mais encomendas)
     */
    public function encomendas(): HasMany
    {
        return $this->hasMany(\App\Models\Encomenda::class, 'proposta_id');
    }

    /**
     * Relacionamento com a primeira encomenda criada
     */
    public function encomenda(): HasOne
    {
        return $this->hasOne(\App\Models\Encomenda::class, 'proposta_id');
    }

    /**
     * Scope para propostas fechadas
     */
    public function scopeFechadas($query)
    {
        return $query->where('estado', 'fechado');
    }

    /**
     * Scope para propostas em rascunho
     */
    public function scopeRascunho($query)
    {
        return $query->where('estado', 'rascunho');
    }

    /**
     * Scope para propostas vencidas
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
        return '€ ' . number_format($this->valor_total, 2, ',', '.');
    }

    /**
     * Accessor para dias para vencimento
     */
    public function getDiasParaVencimentoAttribute(): int
    {
        return Carbon::parse($this->validade)->diffInDays(now(), false);
    }

    /**
     * Accessor para verificar se está vencida
     */
    public function getVencidaAttribute(): bool
    {
        return Carbon::parse($this->validade)->isPast();
    }

    /**
     * Gerar próximo número da proposta
     */
    public static function gerarProximoNumero(): string
    {
        $ano = now()->year;
        $ultimaProposta = self::where('numero', 'like', "P{$ano}%")
            ->orderBy('numero', 'desc')
            ->first();

        if (!$ultimaProposta) {
            return "P{$ano}/0001";
        }

        // Extrair o número sequencial
        $partes = explode('/', $ultimaProposta->numero);
        $sequencial = (int) end($partes);
        
        return "P{$ano}/" . str_pad($sequencial + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Recalcular valor total baseado nas linhas
     */
    public function recalcularTotal(): void
    {
        $this->valor_total = $this->linhas()->sum('total');
        $this->save();
    }
}