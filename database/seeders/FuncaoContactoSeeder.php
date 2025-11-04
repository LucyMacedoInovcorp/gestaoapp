<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FuncaoContacto;

class FuncaoContactoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $funcoes = [
            [
                'nome' => 'Diretor Geral',
                'descricao' => 'Responsável pela gestão geral da empresa',
                'ativo' => true,
            ],
            [
                'nome' => 'Diretor Comercial',
                'descricao' => 'Responsável pela área comercial e vendas',
                'ativo' => true,
            ],
            [
                'nome' => 'Diretor Financeiro',
                'descricao' => 'Responsável pela área financeira e contabilística',
                'ativo' => true,
            ],
            [
                'nome' => 'Gestor de Compras',
                'descricao' => 'Responsável pela gestão de compras e fornecedores',
                'ativo' => true,
            ],
            [
                'nome' => 'Responsável Técnico',
                'descricao' => 'Responsável pela área técnica e desenvolvimento',
                'ativo' => true,
            ],
            [
                'nome' => 'Contabilista',
                'descricao' => 'Responsável pela contabilidade',
                'ativo' => true,
            ],
            [
                'nome' => 'Vendedor',
                'descricao' => 'Responsável pelas vendas',
                'ativo' => true,
            ],
            [
                'nome' => 'Assistente Administrativo',
                'descricao' => 'Apoio administrativo geral',
                'ativo' => true,
            ],
        ];

        foreach ($funcoes as $funcao) {
            FuncaoContacto::create($funcao);
        }
    }
}
