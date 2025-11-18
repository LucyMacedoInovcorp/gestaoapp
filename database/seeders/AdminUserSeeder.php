<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar se o usuário já existe
        $existingUser = User::where('email', 'admin@techhardware.com')->first();

        if ($existingUser) {
            $this->command->info('Usuário admin já existe!');
            return;
        }

        // Criar usuário admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@techhardware.com',
            'password' => Hash::make('password123'),
            'estado' => 'ativo',
        ]);

        $this->command->info('Usuário admin criado com sucesso!');
        $this->command->info('Email: admin@techhardware.com');
        $this->command->info('Senha: password123');
    }
}
