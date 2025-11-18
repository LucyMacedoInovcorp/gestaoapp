<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Artigo extends Model
{
    use HasFactory;

    protected $table = 'artigos';

    protected $fillable = [
        'referencia',
        'nome',
        'descricao',
        'preco',
        'iva_percentagem',
        'foto_path',
        'observacoes',
        'estado',
        // Campos específicos para hardware tecnológico
        'marca',
        'modelo',
        'tipo_hardware',
        'especificacoes_tecnicas',
        'compatibilidade',
        'garantia_meses',
        'disponivel_stock',
        'stock_minimo',
        'peso_kg',
        'caracteristicas_extras'
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'iva_percentagem' => 'decimal:2',
        'peso_kg' => 'decimal:3',
        'disponivel_stock' => 'boolean',
        'garantia_meses' => 'integer',
        'stock_minimo' => 'integer',
        'caracteristicas_extras' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Atributos que devem ser anexados à representação em array/JSON do modelo.
     */
    protected $appends = [
        'foto_url',
        'preco_com_iva'
    ];

    /**
     * Scope para artigos ativos
     */
    public function scopeAtivos($query)
    {
        return $query->where('estado', 'ativo');
    }

    /**
     * Accessor para URL da foto
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto_path ? asset('storage/' . $this->foto_path) : null;
    }

    /**
     * Accessor para preço com IVA incluído
     */
    public function getPrecoComIvaAttribute()
    {
        return $this->preco * (1 + ($this->iva_percentagem / 100));
    }
}
