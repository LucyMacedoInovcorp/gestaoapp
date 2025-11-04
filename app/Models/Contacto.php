<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contacto extends Model
{
    protected $table = 'contactos';
    
    protected $fillable = [
        'numero',
        'entidade_id',
        'nome',
        'apelido',
        'funcao_contacto_id',
        'telefone',
        'telemovel',
        'email',
        'consentimento_rgpd',
        'observacoes',
        'estado'
    ];

    protected $casts = [
        'consentimento_rgpd' => 'string',
        'estado' => 'string'
    ];

    protected $appends = [
        'entidade_nome',
        'funcao_nome'
    ];

    // Relacionamentos
    public function entidade(): BelongsTo
    {
        return $this->belongsTo(Entidade::class, 'entidade_id');
    }

    public function funcaoContacto(): BelongsTo
    {
        return $this->belongsTo(FuncaoContacto::class, 'funcao_contacto_id');
    }

    // Scopes
    public function scopeAtivos($query)
    {
        return $query->where('estado', 'ativo');
    }

    public function scopeComRGPD($query)
    {
        return $query->where('consentimento_rgpd', 'sim');
    }

    // Accessors
    public function getEntidadeNomeAttribute()
    {
        return $this->entidade?->nome;
    }

    public function getFuncaoNomeAttribute()
    {
        return $this->funcaoContacto?->nome;
    }

    public function getNomeCompletoAttribute()
    {
        return "{$this->nome} {$this->apelido}";
    }
}
