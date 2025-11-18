<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class GrupoPermissoes extends Model
{
    use HasFactory, LogsActivity;

    /**
     * Nome da tabela
     */
    protected $table = 'grupos_permissoes';

    /**
     * Atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'descricao',
        'permissoes',
        'ativo',
    ];

    /**
     * Atributos que devem ser convertidos
     */
    protected $casts = [
        'permissoes' => 'array',
        'ativo' => 'boolean',
    ];

    /**
     * Utilizadores que pertencem a este grupo
     */
    public function users()
    {
        return $this->hasMany(User::class, 'grupo_permissoes_id');
    }

    /**
     * Configuração do Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nome', 'descricao', 'permissoes', 'ativo'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
