<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Carbon\Carbon;

class AtividadeCalendario extends Model
{
    use LogsActivity;

    /**
     * Nome da tabela
     */
    protected $table = 'atividades_calendario';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'data',
        'hora',
        'duracao',
        'partilha',
        'conhecimento',
        'entidade_id',
        'calendario_tipo_id',
        'calendario_acao_id',
        'descricao',
        'estado',
        'utilizador_id',
    ];

    /**
     * Casts para os atributos
     */
    protected $casts = [
        'data' => 'date',
        'duracao' => 'integer',
        'partilha' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com utilizador
     */
    public function utilizador()
    {
        return $this->belongsTo(User::class, 'utilizador_id');
    }

    /**
     * Relacionamento com entidade
     */
    public function entidade()
    {
        return $this->belongsTo(Entidade::class);
    }

    /**
     * Relacionamento com tipo de calendário
     */
    public function tipo()
    {
        return $this->belongsTo(CalendarioTipo::class, 'calendario_tipo_id');
    }

    /**
     * Relacionamento com ação de calendário
     */
    public function acao()
    {
        return $this->belongsTo(CalendarioAcao::class, 'calendario_acao_id');
    }

    /**
     * Accessor para data/hora combinadas
     */
    public function getDataHoraAttribute()
    {
        if (!$this->data || !$this->hora) {
            return null;
        }
        
        // O campo hora já vem como HH:MM:SS do banco
        $hora = is_string($this->hora) ? 
            substr($this->hora, 0, 8) : // pega HH:MM:SS
            (is_object($this->hora) ? $this->hora->format('H:i:s') : '00:00:00');
        
        return $this->data->format('Y-m-d') . ' ' . $hora;
    }

    /**
     * Accessor para data/hora fim baseada na duração
     */
    public function getDataHoraFimAttribute()
    {
        if (!$this->data_hora || !$this->duracao) {
            return null;
        }
        
        try {
            $inicio = Carbon::parse($this->data_hora);
            return $inicio->addMinutes($this->duracao);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Scope para filtrar por utilizador
     */
    public function scopePorUtilizador($query, $utilizadorId)
    {
        return $query->where('utilizador_id', $utilizadorId);
    }

    /**
     * Scope para filtrar por entidade
     */
    public function scopePorEntidade($query, $entidadeId)
    {
        return $query->where('entidade_id', $entidadeId);
    }

    /**
     * Scope para filtrar por período
     */
    public function scopeNoPeriodo($query, $dataInicio, $dataFim)
    {
        return $query->whereBetween('data', [$dataInicio, $dataFim]);
    }

    /**
     * Scope para atividades partilhadas
     */
    public function scopePartilhadas($query)
    {
        return $query->where('partilha', true);
    }

    /**
     * Configuração do Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['data', 'hora', 'duracao', 'descricao', 'estado'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
