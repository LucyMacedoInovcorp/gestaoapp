<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FaturaFornecedor extends Model
{
    use HasFactory;

    protected $table = 'faturas_fornecedor';

    protected $fillable = [
        'numero',
        'data_fatura',
        'data_vencimento',
        'fornecedor_id',
        'encomenda_fornecedor_id',
        'valor_total',
        'documento_path',
        'documento_nome',
        'comprovativo_path',
        'comprovativo_nome',
        'estado',
        'data_pagamento',
        'observacoes',
    ];

    protected $casts = [
        'data_fatura' => 'date',
        'data_vencimento' => 'date',
        'data_pagamento' => 'datetime',
        'valor_total' => 'decimal:2',
    ];

    /**
     * Relacionamento com o fornecedor (entidade)
     */
    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Entidade::class, 'fornecedor_id');
    }

    /**
     * Relacionamento com a encomenda do fornecedor (opcional)
     */
    public function encomendaFornecedor(): BelongsTo
    {
        return $this->belongsTo(Encomenda::class, 'encomenda_fornecedor_id');
    }

    /**
     * Gera o próximo número da fatura
     */
    public static function gerarProximoNumero(): string
    {
        $ano = date('Y');
        $ultimaFatura = self::where('numero', 'like', "FF{$ano}%")
            ->orderBy('numero', 'desc')
            ->first();

        if ($ultimaFatura) {
            $ultimoNumero = (int) substr($ultimaFatura->numero, 6);
            $novoNumero = $ultimoNumero + 1;
        } else {
            $novoNumero = 1;
        }

        return sprintf('FF%s%04d', $ano, $novoNumero);
    }

    /**
     * Verifica se a fatura está em atraso
     */
    public function getEmAtrasoAttribute(): bool
    {
        return $this->estado === 'pendente_pagamento' && 
               $this->data_vencimento < now()->toDateString();
    }

    /**
     * Calcula os dias em atraso
     */
    public function getDiasAtrasoAttribute(): int
    {
        if (!$this->em_atraso) {
            return 0;
        }

        return now()->diffInDays($this->data_vencimento);
    }

    /**
     * Marca a fatura como paga
     */
    public function marcarComoPaga(): void
    {
        $this->update([
            'estado' => 'paga',
            'data_pagamento' => now(),
        ]);
    }

    /**
     * Upload do documento da fatura
     */
    public function uploadDocumento($file): void
    {
        // Remover documento anterior se existir
        if ($this->documento_path) {
            Storage::disk('public')->delete($this->documento_path);
        }

        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('faturas_fornecedor/documentos', $filename, 'public');

        $this->update([
            'documento_path' => $path,
            'documento_nome' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Upload do comprovativo de pagamento
     */
    public function uploadComprovativo($file): void
    {
        // Remover comprovativo anterior se existir
        if ($this->comprovativo_path) {
            Storage::disk('public')->delete($this->comprovativo_path);
        }

        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('faturas_fornecedor/comprovativos', $filename, 'public');

        $this->update([
            'comprovativo_path' => $path,
            'comprovativo_nome' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Obtém a URL do documento
     */
    public function getDocumentoUrlAttribute(): ?string
    {
        return $this->documento_path ? asset('storage/' . $this->documento_path) : null;
    }

    /**
     * Obtém a URL do comprovativo
     */
    public function getComprovantivoUrlAttribute(): ?string
    {
        return $this->comprovativo_path ? asset('storage/' . $this->comprovativo_path) : null;
    }

    /**
     * Calcula estatísticas de faturas
     */
    public static function calcularEstatisticas(): array
    {
        $total = self::count();
        $pendentes = self::where('estado', 'pendente_pagamento')->count();
        $pagas = self::where('estado', 'paga')->count();
        $emAtraso = self::where('estado', 'pendente_pagamento')
            ->where('data_vencimento', '<', now()->toDateString())
            ->count();
        $valorPendente = self::where('estado', 'pendente_pagamento')->sum('valor_total');
        $valorPago = self::where('estado', 'paga')->sum('valor_total');

        return [
            'total' => $total,
            'pendentes' => $pendentes,
            'pagas' => $pagas,
            'em_atraso' => $emAtraso,
            'valor_pendente' => $valorPendente,
            'valor_pago' => $valorPago,
        ];
    }

    /**
     * Boot do modelo para gerar número automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($fatura) {
            if (!$fatura->numero) {
                $fatura->numero = self::gerarProximoNumero();
            }
        });

        // Remover arquivos quando deletar a fatura
        static::deleted(function ($fatura) {
            if ($fatura->documento_path) {
                Storage::disk('public')->delete($fatura->documento_path);
            }
            if ($fatura->comprovativo_path) {
                Storage::disk('public')->delete($fatura->comprovativo_path);
            }
        });
    }
}