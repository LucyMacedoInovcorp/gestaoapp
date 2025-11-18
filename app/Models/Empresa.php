<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Empresa extends Model
{
    use LogsActivity;

    /**
     * Nome da tabela
     */
    protected $table = 'empresa';

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'nome',
        'logotipo',
        'morada',
        'codigo_postal',
        'localidade',
        'numero_contribuinte',
    ];

    /**
     * Casts para os atributos
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Obter a instância singleton da empresa
     */
    public static function getInstance()
    {
        $empresa = static::first();
        
        if (!$empresa) {
            $empresa = static::create([
                'nome' => 'Minha Empresa',
                'morada' => '',
                'codigo_postal' => '',
                'localidade' => '',
                'numero_contribuinte' => '',
            ]);
        }

        return $empresa;
    }

    /**
     * Obter URL completa do logotipo
     */
    public function getLogotipoUrlAttribute()
    {
        if (!$this->logotipo) {
            return null;
        }

        // Usa asset() para garantir que a URL seja sempre correta
        return asset('storage/' . $this->logotipo);
    }

    /**
     * Configuração do Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nome', 'morada', 'codigo_postal', 'localidade', 'numero_contribuinte'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
