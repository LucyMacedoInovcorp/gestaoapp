<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empresa;

class EmpresaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar se já existe uma empresa configurada
        $empresaExistente = Empresa::first();
        
        if ($empresaExistente) {
            $this->command->info('Empresa já configurada - dados não alterados.');
            return;
        }

        // Criar dados padrão da empresa
        Empresa::create([
            'nome' => 'TechHardware Pro',
            'morada' => 'Rua de Exemplo, 123',
            'codigo_postal' => '1000-000',
            'localidade' => 'Lisboa',
            'numero_contribuinte' => '123456789',
        ]);

        $this->command->info('Dados padrão da empresa criados com sucesso!');
    }
}
