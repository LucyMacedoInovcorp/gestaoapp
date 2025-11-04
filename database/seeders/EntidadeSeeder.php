<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entidade;

class EntidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entidades = [
            [
                'numero' => 'CLI001',
                'tipo' => ['cliente', 'fornecedor'],
                'nif' => '123456789',
                'nome' => 'TechSolutions Lda',
                'morada' => 'Rua da Tecnologia, 123',
                'codigo_postal' => '1000-001',
                'localidade' => 'Lisboa',
                'pais_id' => 1,
                'telefone' => '213456789',
                'telemovel' => '912345678',
                'website' => 'https://techsolutions.pt',
                'email' => 'geral@techsolutions.pt',
                'consentimento_rgpd' => 'sim',
                'observacoes' => 'Cliente preferencial com condições especiais',
                'estado' => 'ativo',
            ],
            [
                'numero' => 'FOR001',
                'tipo' => ['fornecedor'],
                'nif' => '987654321',
                'nome' => 'Materiais & Equipamentos SA',
                'morada' => 'Zona Industrial, Lote 45',
                'codigo_postal' => '2500-123',
                'localidade' => 'Caldas da Rainha',
                'pais_id' => 1,
                'telefone' => '262123456',
                'telemovel' => '918765432',
                'website' => 'https://materiais-eq.pt',
                'email' => 'comercial@materiais-eq.pt',
                'consentimento_rgpd' => 'sim',
                'observacoes' => 'Fornecedor principal de equipamentos',
                'estado' => 'ativo',
            ],
            [
                'numero' => 'CLI002',
                'tipo' => ['cliente'],
                'nif' => '456789123',
                'nome' => 'Inovação Digital Lda',
                'morada' => 'Avenida da República, 456',
                'codigo_postal' => '4000-456',
                'localidade' => 'Porto',
                'pais_id' => 1,
                'telefone' => '223456789',
                'telemovel' => '934567890',
                'website' => 'https://inovacaodigital.pt',
                'email' => 'info@inovacaodigital.pt',
                'consentimento_rgpd' => 'sim',
                'observacoes' => 'Cliente com pagamento a 30 dias',
                'estado' => 'ativo',
            ],
            [
                'numero' => 'FOR002',
                'tipo' => ['fornecedor'],
                'nif' => '789123456',
                'nome' => 'Serviços Globais Unipessoal Lda',
                'morada' => 'Rua dos Serviços, 789',
                'codigo_postal' => '3000-789',
                'localidade' => 'Coimbra',
                'pais_id' => 1,
                'telefone' => '239123456',
                'telemovel' => '967890123',
                'website' => 'https://servicosglobais.pt',
                'email' => 'contacto@servicosglobais.pt',
                'consentimento_rgpd' => 'nao',
                'observacoes' => 'Fornecedor de serviços de consultoria',
                'estado' => 'ativo',
            ],
            [
                'numero' => 'CLI003',
                'tipo' => ['cliente'],
                'nif' => '321654987',
                'nome' => 'StartUp Ventures SA',
                'morada' => 'Praça do Comércio, 12',
                'codigo_postal' => '1100-148',
                'localidade' => 'Lisboa',
                'pais_id' => 1,
                'telefone' => '210987654',
                'telemovel' => '912098765',
                'website' => 'https://startupventures.pt',
                'email' => 'hello@startupventures.pt',
                'consentimento_rgpd' => 'sim',
                'observacoes' => 'Cliente novo, ainda em avaliação',
                'estado' => 'ativo',
            ],
        ];

        foreach ($entidades as $entidade) {
            Entidade::create($entidade);
        }
    }
}
