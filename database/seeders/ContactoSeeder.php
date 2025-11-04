<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contacto;
use App\Models\Entidade;
use App\Models\FuncaoContacto;

class ContactoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obter algumas entidades e funções para associar aos contactos
        $entidades = Entidade::all();
        $funcoes = FuncaoContacto::all();

        if ($entidades->count() > 0 && $funcoes->count() > 0) {
            $contactos = [
                [
                    'numero' => 'CT001',
                    'entidade_id' => $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Diretor Geral')->first()?->id ?? $funcoes->first()->id,
                    'nome' => 'João',
                    'apelido' => 'Silva',
                    'email' => 'joao.silva@techsolutions.pt',
                    'telefone' => '213456789',
                    'telemovel' => '912345678',
                    'consentimento_rgpd' => 'sim',
                    'estado' => 'ativo',
                    'observacoes' => 'Contacto principal da empresa',
                ],
                [
                    'numero' => 'CT002',
                    'entidade_id' => $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Diretor Comercial')->first()?->id ?? $funcoes->skip(1)->first()->id,
                    'nome' => 'Maria',
                    'apelido' => 'Santos',
                    'email' => 'maria.santos@techsolutions.pt',
                    'telefone' => '213456790',
                    'telemovel' => '912345679',
                    'consentimento_rgpd' => 'sim',
                    'estado' => 'ativo',
                    'observacoes' => 'Responsável por negociações comerciais',
                ],
                [
                    'numero' => 'CT003',
                    'entidade_id' => $entidades->skip(1)->first()->id ?? $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Gestor de Compras')->first()?->id ?? $funcoes->first()->id,
                    'nome' => 'António',
                    'apelido' => 'Costa',
                    'email' => 'antonio.costa@materiais-eq.pt',
                    'telefone' => '262123456',
                    'telemovel' => '918765432',
                    'consentimento_rgpd' => 'sim',
                    'estado' => 'ativo',
                    'observacoes' => 'Disponível de segunda a sexta das 9h às 18h',
                ],
                [
                    'numero' => 'CT004',
                    'entidade_id' => $entidades->skip(2)->first()->id ?? $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Responsável Técnico')->first()?->id ?? $funcoes->first()->id,
                    'nome' => 'Ana',
                    'apelido' => 'Pereira',
                    'email' => 'ana.pereira@inovacaodigital.pt',
                    'telefone' => '223456789',
                    'telemovel' => '934567890',
                    'consentimento_rgpd' => 'sim',
                    'estado' => 'ativo',
                    'observacoes' => 'Especialista em desenvolvimento de software',
                ],
                [
                    'numero' => 'CT005',
                    'entidade_id' => $entidades->skip(3)->first()->id ?? $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Contabilista')->first()?->id ?? $funcoes->first()->id,
                    'nome' => 'Carlos',
                    'apelido' => 'Ferreira',
                    'email' => 'carlos.ferreira@servicosglobais.pt',
                    'telefone' => '239123456',
                    'telemovel' => '967890123',
                    'consentimento_rgpd' => 'nao',
                    'estado' => 'ativo',
                    'observacoes' => 'Responsável pela contabilidade e faturação',
                ],
                [
                    'numero' => 'CT006',
                    'entidade_id' => $entidades->skip(4)->first()->id ?? $entidades->first()->id,
                    'funcao_contacto_id' => $funcoes->where('nome', 'Vendedor')->first()?->id ?? $funcoes->first()->id,
                    'nome' => 'Sofia',
                    'apelido' => 'Rodrigues',
                    'email' => 'sofia.rodrigues@startupventures.pt',
                    'telefone' => '210987654',
                    'telemovel' => '912098765',
                    'consentimento_rgpd' => 'sim',
                    'estado' => 'ativo',
                    'observacoes' => 'Jovem empreendedora, muito dinâmica',
                ],
            ];

            foreach ($contactos as $contacto) {
                Contacto::create($contacto);
            }
        }
    }
}
