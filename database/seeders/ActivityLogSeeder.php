<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Activitylog\Models\Activity;
use App\Models\User;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('Nenhum utilizador encontrado. Execute primeiro o UserSeeder.');
            return;
        }

        $menus = [
            'Gestão de Acessos - Utilizadores',
            'Gestão de Acessos - Permissões', 
            'Clientes',
            'Fornecedores',
            'Artigos',
            'Propostas',
            'Encomendas',
        ];

        $acoes = [
            'created' => 'Criou',
            'updated' => 'Atualizou', 
            'deleted' => 'Eliminou',
            'viewed' => 'Visualizou',
            'login' => 'Fez login',
            'logout' => 'Fez logout',
        ];

        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Edge/91.0.864.59',
        ];

        $ips = [
            '192.168.1.100',
            '192.168.1.101', 
            '10.0.0.50',
            '172.16.0.25',
            '192.168.0.150',
        ];

        // Gerar 100 logs dos últimos 30 dias
        for ($i = 0; $i < 100; $i++) {
            $user = $users->random();
            $menu = $menus[array_rand($menus)];
            $acaoKey = array_rand($acoes);
            $acao = $acoes[$acaoKey];
            $userAgent = $userAgents[array_rand($userAgents)];
            $ip = $ips[array_rand($ips)];
            
            // Criar datas aleatórias nos últimos 30 dias
            $createdAt = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

            Activity::create([
                'log_name' => $menu,
                'description' => $acao . ' ' . strtolower($menu),
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'menu' => $menu,
                    'ip' => $ip,
                    'user_agent' => $userAgent,
                ]),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        // Gerar alguns logs de hoje para testes
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $menu = $menus[array_rand($menus)];
            $acaoKey = array_rand($acoes);
            $acao = $acoes[$acaoKey];
            $userAgent = $userAgents[array_rand($userAgents)];
            $ip = $ips[array_rand($ips)];
            
            $createdAt = Carbon::today()->addHours(rand(8, 18))->addMinutes(rand(0, 59));

            Activity::create([
                'log_name' => $menu,
                'description' => $acao . ' ' . strtolower($menu),
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'causer_type' => User::class,
                'causer_id' => $user->id,
                'properties' => json_encode([
                    'menu' => $menu,
                    'ip' => $ip,
                    'user_agent' => $userAgent,
                ]),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->command->info('Activity logs criados com sucesso!');
    }
}
