<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignRolesToUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Buscar o primeiro utilizador (provavelmente admin)
        $firstUser = User::first();
        
        if ($firstUser) {
            // Buscar role de Administrador
            $adminRole = Role::where('name', 'Administrador')->first();
            
            if ($adminRole) {
                $firstUser->assignRole($adminRole);
                $this->command->info("Role 'Administrador' atribuído ao utilizador: {$firstUser->email}");
            }
        }

        // Atribuir roles aleatórios a outros utilizadores
        $otherUsers = User::where('id', '!=', $firstUser?->id ?? 0)->get();
        $roles = Role::all();
        
        foreach ($otherUsers as $user) {
            if ($roles->isNotEmpty()) {
                $randomRole = $roles->random();
                $user->assignRole($randomRole);
                $this->command->info("Role '{$randomRole->name}' atribuído ao utilizador: {$user->email}");
            }
        }
    }
}
