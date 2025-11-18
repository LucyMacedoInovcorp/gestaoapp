<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CalendarioTipo;

class CalendarioTipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            [
                'nome' => 'Reunião',
                'cor' => '#3b82f6',
                'descricao' => 'Reuniões com clientes, fornecedores ou equipa',
            ],
            [
                'nome' => 'Visita Cliente',
                'cor' => '#10b981',
                'descricao' => 'Visitas comerciais a clientes',
            ],
            [
                'nome' => 'Chamada Telefónica',
                'cor' => '#f59e0b',
                'descricao' => 'Contactos telefónicos',
            ],
            [
                'nome' => 'Apresentação',
                'cor' => '#8b5cf6',
                'descricao' => 'Apresentações de produtos ou serviços',
            ],
            [
                'nome' => 'Follow-up',
                'cor' => '#06b6d4',
                'descricao' => 'Acompanhamento de oportunidades',
            ],
            [
                'nome' => 'Evento',
                'cor' => '#f97316',
                'descricao' => 'Eventos, feiras e conferências',
            ],
            [
                'nome' => 'Tarefa Interna',
                'cor' => '#6b7280',
                'descricao' => 'Tarefas administrativas e internas',
            ],
        ];

        foreach ($tipos as $tipo) {
            CalendarioTipo::firstOrCreate(
                ['nome' => $tipo['nome']],
                $tipo
            );
        }

        $this->command->info('Tipos de calendário criados com sucesso!');
    }
}
