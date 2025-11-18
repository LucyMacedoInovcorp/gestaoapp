<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Artigo;

class ArtigoSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $artigos = [
            [
                'referencia' => 'ART001',
                'nome' => 'Laptop Dell Inspiron 15',
                'descricao' => 'Laptop Dell Inspiron 15 com processador Intel i5, 8GB RAM, 256GB SSD',
                'preco' => 799.99,
                'iva_percentagem' => 23.00,
                'observacoes' => 'Artigo em destaque - alta procura',
                'estado' => 'ativo'
            ],
            [
                'referencia' => 'ART002',
                'nome' => 'Mouse Óptico Wireless',
                'descricao' => 'Mouse óptico sem fios com receptor USB, 3 botões, alcance de 10 metros',
                'preco' => 24.90,
                'iva_percentagem' => 23.00,
                'observacoes' => 'Compatível com Windows e Mac',
                'estado' => 'ativo'
            ],
            [
                'referencia' => 'ART003',
                'nome' => 'Teclado Mecânico RGB',
                'descricao' => 'Teclado mecânico com iluminação RGB, switches azuis, layout português',
                'preco' => 89.99,
                'iva_percentagem' => 23.00,
                'observacoes' => 'Ideal para gaming e escritório',
                'estado' => 'ativo'
            ],
            [
                'referencia' => 'ART004',
                'nome' => 'Monitor 24" Full HD',
                'descricao' => 'Monitor LED 24 polegadas, resolução 1920x1080, HDMI e VGA',
                'preco' => 159.99,
                'iva_percentagem' => 23.00,
                'observacoes' => 'Perfeito para uso profissional',
                'estado' => 'ativo'
            ],
            [
                'referencia' => 'ART005',
                'nome' => 'Impressora Multifunções',
                'descricao' => 'Impressora multifunções com scanner, cópia e impressão colorida',
                'preco' => 199.99,
                'iva_percentagem' => 23.00,
                'observacoes' => 'Descontinuado pelo fornecedor',
                'estado' => 'inativo'
            ]
        ];

        foreach ($artigos as $artigo) {
            Artigo::create($artigo);
        }
    }
}
