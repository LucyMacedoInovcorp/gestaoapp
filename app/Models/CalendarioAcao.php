<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class CalendarioAcao extends Model
{
    use LogsActivity;

    /**
     * Nome da tabela
     */
    protected $table = 'calendario_acoes';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'icone',
        'descricao',
        'ativo',
    ];

    /**
     * Casts para os atributos
     */
    protected $casts = [
        'ativo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com atividades
     */
    public function atividades()
    {
        return $this->hasMany(AtividadeCalendario::class);
    }

    /**
     * Scope para ações ativas
     */
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Configuração do Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nome', 'icone', 'descricao', 'ativo'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
