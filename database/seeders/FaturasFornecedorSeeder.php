<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FaturaFornecedor;
use App\Models\Entidade;
use App\Models\Encomenda;
use Carbon\Carbon;

class FaturasFornecedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Primeiro, criar alguns fornecedores se não existirem
        $fornecedores = [
            [
                'numero' => 'F001',
                'nome' => 'Tech Solutions Lda',
                'email' => 'financeiro@techsolutions.pt',
                'telefone' => '+351 210 123 456',
                'tipo' => ['fornecedor'],
                'nif' => '123456789',
                'morada' => 'Rua da Tecnologia, 123',
                'codigo_postal' => '1000-001',
                'localidade' => 'Lisboa',
                'pais_id' => 1
            ],
            [
                'numero' => 'F002',
                'nome' => 'Material de Escritório SA',
                'email' => 'contabilidade@materialescritorío.pt',
                'telefone' => '+351 220 987 654',
                'tipo' => ['fornecedor'],
                'nif' => '987654321',
                'morada' => 'Avenida dos Materiais, 456',
                'codigo_postal' => '4000-002',
                'localidade' => 'Porto',
                'pais_id' => 1
            ],
            [
                'numero' => 'F003',
                'nome' => 'Serviços de Limpeza Porto',
                'email' => 'admin@limpezaporto.pt',
                'telefone' => '+351 225 555 777',
                'tipo' => ['fornecedor'],
                'nif' => '555777999',
                'morada' => 'Rua da Limpeza, 789',
                'codigo_postal' => '4100-003',
                'localidade' => 'Porto',
                'pais_id' => 1
            ],
            [
                'numero' => 'F004',
                'nome' => 'Energia Verde Unipessoal',
                'email' => 'faturas@energiaverde.pt',
                'telefone' => '+351 211 333 444',
                'tipo' => ['fornecedor'],
                'nif' => '333444555',
                'morada' => 'Praça da Energia, 101',
                'codigo_postal' => '2700-004',
                'localidade' => 'Amadora',
                'pais_id' => 1
            ],
            [
                'numero' => 'F005',
                'nome' => 'Consultoria Fiscal & Contábil',
                'email' => 'geral@consultoriafiscal.pt',
                'telefone' => '+351 213 777 888',
                'tipo' => ['fornecedor'],
                'nif' => '777888999',
                'morada' => 'Largo da Consultoria, 202',
                'codigo_postal' => '1200-005',
                'localidade' => 'Lisboa',
                'pais_id' => 1
            ]
        ];

        $fornecedoresIds = [];
        foreach ($fornecedores as $fornecedor) {
            $entidade = Entidade::firstOrCreate(
                ['nif' => $fornecedor['nif']],
                $fornecedor
            );
            $fornecedoresIds[] = $entidade->id;
        }

        // Criar algumas encomendas de fornecedor para relacionar
        $encomendasIds = [];
        if (Encomenda::count() > 0) {
            $encomendasIds = Encomenda::where('tipo', 'fornecedor')
                ->pluck('id')
                ->take(3)
                ->toArray();
        }

        // Dados das faturas fictícias
        $faturas = [
            [
                'data_fatura' => '2025-10-15',
                'data_vencimento' => '2025-11-15',
                'fornecedor_id' => $fornecedoresIds[0],
                'encomenda_fornecedor_id' => !empty($encomendasIds) ? $encomendasIds[0] ?? null : null,
                'valor_total' => 2450.75,
                'estado' => 'paga',
                'data_pagamento' => '2025-11-10 14:30:00',
                'observacoes' => 'Fatura referente à implementação do novo sistema de gestão. Pagamento efetuado via transferência bancária.'
            ],
            [
                'data_fatura' => '2025-10-28',
                'data_vencimento' => '2025-11-28',
                'fornecedor_id' => $fornecedoresIds[1],
                'valor_total' => 387.50,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Material de escritório - resmas de papel, canetas e material diversos para o mês de outubro.'
            ],
            [
                'data_fatura' => '2025-10-01',
                'data_vencimento' => '2025-10-31', // Vencida
                'fornecedor_id' => $fornecedoresIds[2],
                'valor_total' => 890.00,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Serviços de limpeza do trimestre. ATENÇÃO: Fatura em atraso!'
            ],
            [
                'data_fatura' => '2025-11-01',
                'data_vencimento' => '2025-12-01',
                'fornecedor_id' => $fornecedoresIds[3],
                'encomenda_fornecedor_id' => !empty($encomendasIds) ? $encomendasIds[1] ?? null : null,
                'valor_total' => 1250.30,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Fatura mensal de eletricidade e gás. Consumo elevado devido ao aumento da atividade.'
            ],
            [
                'data_fatura' => '2025-09-15',
                'data_vencimento' => '2025-10-15',
                'fornecedor_id' => $fornecedoresIds[4],
                'valor_total' => 1850.00,
                'estado' => 'paga',
                'data_pagamento' => '2025-10-12 16:45:00',
                'observacoes' => 'Honorários de consultoria fiscal do 3º trimestre de 2025. Inclui análise fiscal e preparação de documentos.'
            ],
            [
                'data_fatura' => '2025-11-03',
                'data_vencimento' => '2025-12-03',
                'fornecedor_id' => $fornecedoresIds[0],
                'valor_total' => 750.90,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Manutenção mensal do sistema e suporte técnico.'
            ],
            [
                'data_fatura' => '2025-10-20',
                'data_vencimento' => '2025-11-20',
                'fornecedor_id' => $fornecedoresIds[1],
                'encomenda_fornecedor_id' => !empty($encomendasIds) ? $encomendasIds[2] ?? null : null,
                'valor_total' => 567.25,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Mobiliário de escritório - cadeiras ergonómicas e secretárias ajustáveis.'
            ],
            [
                'data_fatura' => '2025-08-30',
                'data_vencimento' => '2025-09-30', // Muito vencida
                'fornecedor_id' => $fornecedoresIds[2],
                'valor_total' => 445.80,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Produtos de limpeza e higiene. URGENTE: Pagamento em grande atraso!'
            ],
            [
                'data_fatura' => '2025-11-04',
                'data_vencimento' => '2025-12-04',
                'fornecedor_id' => $fornecedoresIds[3],
                'valor_total' => 298.60,
                'estado' => 'pendente_pagamento',
                'observacoes' => 'Fatura de água e saneamento do mês anterior.'
            ],
            [
                'data_fatura' => '2025-10-10',
                'data_vencimento' => '2025-11-10',
                'fornecedor_id' => $fornecedoresIds[4],
                'valor_total' => 3250.00,
                'estado' => 'paga',
                'data_pagamento' => '2025-11-08 10:15:00',
                'observacoes' => 'Auditoria anual e certificação contabilística. Trabalho concluído com sucesso.'
            ]
        ];

        // Criar as faturas
        foreach ($faturas as $faturaData) {
            FaturaFornecedor::create($faturaData);
        }

        $this->command->info('✅ Criadas ' . count($faturas) . ' faturas de fornecedor fictícias');
        $this->command->info('✅ Criados ' . count($fornecedores) . ' fornecedores fictícios');
        $this->command->info('');
        $this->command->info('📊 Resumo dos dados criados:');
        $this->command->info('   - Faturas pagas: ' . collect($faturas)->where('estado', 'paga')->count());
        $this->command->info('   - Faturas pendentes: ' . collect($faturas)->where('estado', 'pendente_pagamento')->count());
        $this->command->info('   - Faturas em atraso: ' . collect($faturas)->where('data_vencimento', '<', now()->toDateString())->where('estado', 'pendente_pagamento')->count());
        $this->command->info('   - Valor total pendente: €' . number_format(collect($faturas)->where('estado', 'pendente_pagamento')->sum('valor_total'), 2));
        $this->command->info('   - Valor total pago: €' . number_format(collect($faturas)->where('estado', 'paga')->sum('valor_total'), 2));
    }
}
