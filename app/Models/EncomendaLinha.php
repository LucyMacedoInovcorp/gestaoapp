<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EncomendaLinha extends Model
{
    use HasFactory;

    protected $table = 'encomenda_linhas';

    protected $fillable = [
        'encomenda_id',
        'artigo_id',
        'fornecedor_id',
        'quantidade',
        'preco_unitario',
        'desconto_percentagem',
        'desconto_valor',
        'subtotal',
        'iva_percentagem',
        'iva_valor',
        'total',
        'observacoes'
    ];

    protected $casts = [
        'quantidade' => 'decimal:2',
        'preco_unitario' => 'decimal:2',
        'desconto_percentagem' => 'decimal:2',
        'desconto_valor' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'iva_percentagem' => 'decimal:2',
        'iva_valor' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = [
        'preco_unitario_formatado',
        'total_formatado'
    ];

    /**
     * Relacionamento com Encomenda
     */
    public function encomenda(): BelongsTo
    {
        return $this->belongsTo(Encomenda::class);
    }

    /**
     * Relacionamento com Artigo
     */
    public function artigo(): BelongsTo
    {
        return $this->belongsTo(Artigo::class);
    }

    /**
     * Relacionamento com Fornecedor (Entidade)
     */
    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }

    /**
     * Accessor para preço unitário formatado
     */
    public function getPrecoUnitarioFormatadoAttribute(): string
    {
        return '€ ' . number_format($this->preco_unitario, 2, ',', '.');
    }

    /**
     * Accessor para total formatado
     */
    public function getTotalFormatadoAttribute(): string
    {
        return '€ ' . number_format($this->total, 2, ',', '.');
    }

    /**
     * Calcular valores da linha automaticamente
     */
    public function calcularValores(): void
    {
        // Calcular subtotal
        $this->subtotal = $this->quantidade * $this->preco_unitario;

        // Aplicar desconto
        if ($this->desconto_percentagem > 0) {
            $this->desconto_valor = $this->subtotal * ($this->desconto_percentagem / 100);
        }

        $subtotalComDesconto = $this->subtotal - $this->desconto_valor;

        // Calcular IVA (usar IVA do artigo se não foi especificado)
        if (!$this->iva_percentagem && $this->artigo) {
            $this->iva_percentagem = $this->artigo->iva_percentagem;
        }

        $this->iva_valor = $subtotalComDesconto * ($this->iva_percentagem / 100);
        $this->total = $subtotalComDesconto + $this->iva_valor;
    }

    /**
     * Boot method para calcular valores automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($linha) {
            $linha->calcularValores();
        });

        static::saved(function ($linha) {
            // Recalcular total da encomenda após salvar a linha
            $linha->encomenda->recalcularTotal();
        });

        static::deleted(function ($linha) {
            // Recalcular total da encomenda após deletar a linha
            if ($linha->encomenda) {
                $linha->encomenda->recalcularTotal();
            }
        });
    }
}
