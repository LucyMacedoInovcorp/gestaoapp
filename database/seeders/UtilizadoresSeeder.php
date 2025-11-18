<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UtilizadoresSeeder extends Seeder
{
    public function run(): void
    {
        // Criar utilizador administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@gestaoapp.com',
            'password' => Hash::make('password123'),
            'telemovel' => '+351 912 345 678',
            'grupo_permissoes_id' => 1,
            'estado' => 'ativo',
            'email_verified_at' => now(),
        ]);

        // Criar gestor
        User::create([
            'name' => 'João Silva',
            'email' => 'joao@gestaoapp.com',
            'password' => Hash::make('password123'),
            'telemovel' => '+351 913 456 789',
            'grupo_permissoes_id' => 2,
            'estado' => 'ativo',
            'email_verified_at' => now(),
        ]);

        // Criar utilizador básico
        User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@gestaoapp.com',
            'password' => Hash::make('password123'),
            'telemovel' => '+351 914 567 890',
            'grupo_permissoes_id' => 3,
            'estado' => 'ativo',
            'email_verified_at' => now(),
        ]);

        // Criar utilizador inativo
        User::create([
            'name' => 'Pedro Costa',
            'email' => 'pedro@gestaoapp.com',
            'password' => Hash::make('password123'),
            'telemovel' => '+351 915 678 901',
            'grupo_permissoes_id' => null,
            'estado' => 'inativo',
            'email_verified_at' => now(),
        ]);

        // Criar utilizador sem grupo
        User::create([
            'name' => 'Ana Rodrigues',
            'email' => 'ana@gestaoapp.com',
            'password' => Hash::make('password123'),
            'telemovel' => '+351 916 789 012',
            'grupo_permissoes_id' => null,
            'estado' => 'ativo',
            'email_verified_at' => now(),
        ]);
    }
}
