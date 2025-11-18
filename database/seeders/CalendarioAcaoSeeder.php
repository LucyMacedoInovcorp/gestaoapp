<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CalendarioAcao;

class CalendarioAcaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $acoes = [
            [
                'nome' => 'Contactar',
                'icone' => 'phone',
                'descricao' => 'Estabelecer primeiro contacto',
            ],
            [
                'nome' => 'Propor',
                'icone' => 'file-text',
                'descricao' => 'Apresentar proposta comercial',
            ],
            [
                'nome' => 'Negociar',
                'icone' => 'handshake',
                'descricao' => 'Negociar condições e preços',
            ],
            [
                'nome' => 'Fechar',
                'icone' => 'check-circle',
                'descricao' => 'Finalizar negócio',
            ],
            [
                'nome' => 'Acompanhar',
                'icone' => 'eye',
                'descricao' => 'Fazer follow-up',
            ],
            [
                'nome' => 'Resolver',
                'icone' => 'wrench',
                'descricao' => 'Resolver problema ou questão',
            ],
            [
                'nome' => 'Informar',
                'icone' => 'info',
                'descricao' => 'Transmitir informação',
            ],
            [
                'nome' => 'Planear',
                'icone' => 'calendar',
                'descricao' => 'Planear atividade futura',
            ],
            [
                'nome' => 'Formar',
                'icone' => 'graduation-cap',
                'descricao' => 'Sessão de formação',
            ],
            [
                'nome' => 'Demonstrar',
                'icone' => 'play-circle',
                'descricao' => 'Demonstração de produto/serviço',
            ],
        ];

        foreach ($acoes as $acao) {
            CalendarioAcao::firstOrCreate(
                ['nome' => $acao['nome']],
                $acao
            );
        }

        $this->command->info('Ações de calendário criadas com sucesso!');
    }
}
