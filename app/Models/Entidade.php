<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entidade extends Model
{
    protected $table = 'entidades';
    
    protected $fillable = [
        'numero',
        'tipo',
        'nif',
        'nome',
        'morada',
        'codigo_postal',
        'localidade',
        'pais_id',
        'telefone',
        'telemovel',
        'website',
        'email',
        'consentimento_rgpd',
        'observacoes',
        'estado'
    ];

    protected $casts = [
        'tipo' => 'array',
        'consentimento_rgpd' => 'string',
        'estado' => 'string'
    ];

    // Relacionamentos
    public function contactos(): HasMany
    {
        return $this->hasMany(Contacto::class, 'entidade_id');
    }

    // Scopes
    public function scopeAtivas($query)
    {
        return $query->where('estado', 'ativo');
    }

    public function scopeClientes($query)
    {
        return $query->whereJsonContains('tipo', 'cliente');
    }

    public function scopeFornecedores($query)
    {
        return $query->whereJsonContains('tipo', 'fornecedor');
    }

    // Mutators
    public function setTipoAttribute($value)
    {
        $this->attributes['tipo'] = is_array($value) ? json_encode($value) : $value;
    }

    // Accessors
    public function getTipoAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
}
