<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Artigo;

class HardwareArtigosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hardwareItems = [
            // Processadores
            [
                'referencia' => 'CPU-001-AMD-7800X3D',
                'nome' => 'AMD Ryzen 7 7800X3D',
                'descricao' => 'Processador AMD Ryzen 7 7800X3D com tecnologia 3D V-Cache para gaming de alta performance.',
                'marca' => 'AMD',
                'modelo' => '7800X3D',
                'tipo_hardware' => 'CPU',
                'especificacoes_tecnicas' => '8 cores, 16 threads, 4.2GHz base / 5.0GHz boost, 96MB cache, AM5',
                'compatibilidade' => 'Socket AM5, DDR5',
                'preco' => 449.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 36,
                'peso_kg' => 0.050,
                'caracteristicas_extras' => [
                    'TDP' => '120W',
                    'Arquitetura' => 'Zen 4',
                    'Processo' => '5nm',
                    'Suporte_PCIe' => '5.0'
                ]
            ],
            [
                'referencia' => 'CPU-002-INTEL-14700K',
                'nome' => 'Intel Core i7-14700K',
                'descricao' => 'Processador Intel Core i7-14700K de 14ª geração para workstations e gaming.',
                'marca' => 'Intel',
                'modelo' => 'i7-14700K',
                'tipo_hardware' => 'CPU',
                'especificacoes_tecnicas' => '20 cores (8P+12E), 28 threads, 3.4GHz base / 5.6GHz boost, LGA1700',
                'compatibilidade' => 'Socket LGA1700, DDR4/DDR5',
                'preco' => 419.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 36,
                'peso_kg' => 0.045,
                'caracteristicas_extras' => [
                    'TDP' => '125W',
                    'Arquitetura' => 'Raptor Lake Refresh',
                    'Processo' => '10nm',
                    'Suporte_PCIe' => '5.0'
                ]
            ],
            // Placas Gráficas
            [
                'referencia' => 'GPU-001-RTX-4070-SUPER',
                'nome' => 'NVIDIA GeForce RTX 4070 SUPER',
                'descricao' => 'Placa gráfica NVIDIA RTX 4070 SUPER com DLSS 3 e Ray Tracing de nova geração.',
                'marca' => 'NVIDIA',
                'modelo' => 'RTX 4070 SUPER',
                'tipo_hardware' => 'GPU',
                'especificacoes_tecnicas' => '7168 CUDA Cores, 12GB GDDR6X, 192-bit, 2475MHz boost',
                'compatibilidade' => 'PCIe 4.0 x16, DirectX 12 Ultimate',
                'preco' => 649.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 24,
                'peso_kg' => 1.250,
                'caracteristicas_extras' => [
                    'TDP' => '220W',
                    'Arquitetura' => 'Ada Lovelace',
                    'Processo' => '5nm',
                    'Ray_Tracing' => 'Gen 3',
                    'DLSS' => '3.0'
                ]
            ],
            // Memórias RAM
            [
                'referencia' => 'RAM-001-CORSAIR-DDR5-6000',
                'nome' => 'Corsair Vengeance DDR5-6000 32GB (2x16GB)',
                'descricao' => 'Kit de memória DDR5 Corsair Vengeance de alta performance para sistemas AMD e Intel.',
                'marca' => 'Corsair',
                'modelo' => 'Vengeance DDR5',
                'tipo_hardware' => 'RAM',
                'especificacoes_tecnicas' => '32GB (2x16GB), DDR5-6000, CL30, 1.35V, RGB',
                'compatibilidade' => 'DDR5, AMD AM5, Intel LGA1700',
                'preco' => 189.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 120, // 10 anos
                'peso_kg' => 0.200,
                'caracteristicas_extras' => [
                    'Latencia' => 'CL30-36-36-76',
                    'RGB' => 'Corsair iCUE',
                    'Overclocking' => 'XMP 3.0/EXPO'
                ]
            ],
            // Armazenamento SSD
            [
                'referencia' => 'SSD-001-SAMSUNG-980-PRO-2TB',
                'nome' => 'Samsung 980 PRO NVMe SSD 2TB',
                'descricao' => 'SSD NVMe Samsung 980 PRO com tecnologia V-NAND de 6ª geração.',
                'marca' => 'Samsung',
                'modelo' => '980 PRO',
                'tipo_hardware' => 'SSD',
                'especificacoes_tecnicas' => '2TB, NVMe PCIe 4.0 x4, M.2 2280, 7000MB/s read, 6900MB/s write',
                'compatibilidade' => 'PCIe 4.0/3.0, M.2 2280',
                'preco' => 159.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 60,
                'peso_kg' => 0.008,
                'caracteristicas_extras' => [
                    'Interface' => 'PCIe Gen 4.0 x4, NVMe 1.3c',
                    'NAND_Type' => 'Samsung V-NAND 3-bit MLC',
                    'TBW' => '1200 TB',
                    'MTBF' => '1.5 million hours'
                ]
            ],
            // Motherboards
            [
                'referencia' => 'MB-001-ASUS-B650-GAMING',
                'nome' => 'ASUS TUF Gaming B650-PLUS WiFi',
                'descricao' => 'Motherboard ASUS TUF Gaming B650 para processadores AMD Ryzen série 7000.',
                'marca' => 'ASUS',
                'modelo' => 'TUF Gaming B650-PLUS',
                'tipo_hardware' => 'Motherboard',
                'especificacoes_tecnicas' => 'ATX, Socket AM5, 4x DDR5, PCIe 5.0, WiFi 6, 2.5Gb Ethernet',
                'compatibilidade' => 'AMD Ryzen 7000 series, DDR5',
                'preco' => 199.99,
                'iva_percentagem' => 23.00,
                'garantia_meses' => 36,
                'peso_kg' => 1.100,
                'caracteristicas_extras' => [
                    'Chipset' => 'AMD B650',
                    'Memory_Slots' => '4x DIMM DDR5',
                    'Max_Memory' => '128GB',
                    'Expansion_Slots' => '1x PCIe 5.0 x16, 1x PCIe 4.0 x16',
                    'Storage' => '4x M.2, 4x SATA 6Gb/s'
                ]
            ]
        ];

        foreach ($hardwareItems as $item) {
            Artigo::create($item);
        }
    }
}
