<?php

return [
    /*
    |--------------------------------------------------------------------------
    | TechHardware Pro - Configurações
    |--------------------------------------------------------------------------
    |
    | Configurações específicas para a empresa TechHardware Pro
    |
    */

    'empresa' => [
        'nome' => 'TechHardware Pro',
        'nome_completo' => 'TechHardware Pro - Soluções Tecnológicas Lda.',
        'slogan' => 'Tecnologia que Impulsiona o Futuro',
        'logo' => 'THP',
        'nif' => '987654321',
        'capital_social' => '50.000',
        'morada' => 'Parque Tecnológico, Edifício B - 3.º Piso',
        'codigo_postal' => '2740-120',
        'localidade' => 'Oeiras',
        'distrito' => 'Lisboa',
        'telefone_comercial' => '214 567 891',
        'telefone_tecnico' => '214 567 890',
        'telemovel_suporte' => '919 876 543',
        'telemovel_urgencias' => '919 876 544',
        'email_vendas' => 'vendas@techhardware.pt',
        'email_suporte' => 'suporte@techhardware.pt',
        'email_geral' => 'info@techhardware.pt',
        'website' => 'www.techhardware.pt',
    ],

    'banking' => [
        'iban_principal' => 'PT50 0045 0000 00078945123 67',
        'banco_principal' => 'Banco BPI',
        'iban_secundario' => 'PT50 0033 0000 00089756234 89', 
        'banco_secundario' => 'Millennium bcp',
    ],

    'tipos_hardware' => [
        'CPU' => 'Processadores',
        'GPU' => 'Placas Gráficas',
        'RAM' => 'Memórias',
        'SSD' => 'Armazenamento SSD',
        'HDD' => 'Discos Rígidos',
        'Motherboard' => 'Placas Mãe',
        'PSU' => 'Fontes de Alimentação',
        'Cooling' => 'Refrigeração',
        'Case' => 'Caixas de PC',
        'Monitor' => 'Monitores',
        'Keyboard' => 'Teclados',
        'Mouse' => 'Ratos',
        'Headset' => 'Auriculares',
        'Webcam' => 'Câmaras Web',
        'Speaker' => 'Colunas',
        'Network' => 'Equipamento de Rede',
        'Server' => 'Servidores',
        'Laptop' => 'Portáteis',
        'Desktop' => 'Computadores Desktop',
        'Tablet' => 'Tablets',
        'Smartphone' => 'Smartphones',
        'Acessorios' => 'Acessórios',
        'Cabos' => 'Cabos e Conectores',
    ],

    'marcas_hardware' => [
        // Processadores
        'AMD', 'Intel',
        
        // Placas Gráficas
        'NVIDIA', 'AMD', 'ASUS', 'MSI', 'Gigabyte', 'EVGA', 'Zotac',
        
        // Memórias
        'Corsair', 'G.Skill', 'Kingston', 'Crucial', 'Patriot', 'TeamGroup',
        
        // Armazenamento
        'Samsung', 'Western Digital', 'Seagate', 'Crucial', 'Intel', 'ADATA',
        
        // Motherboards
        'ASUS', 'MSI', 'Gigabyte', 'ASRock', 'Biostar',
        
        // Fontes
        'Corsair', 'Seasonic', 'EVGA', 'Cooler Master', 'Thermaltake', 'be quiet!',
        
        // Refrigeração
        'Noctua', 'Cooler Master', 'Arctic', 'be quiet!', 'Corsair', 'NZXT',
        
        // Periféricos
        'Logitech', 'Razer', 'SteelSeries', 'Corsair', 'HyperX', 'Roccat',
        
        // Monitores
        'ASUS', 'Acer', 'LG', 'Samsung', 'Dell', 'BenQ', 'AOC', 'ViewSonic',
        
        // Computadores/Portáteis
        'Dell', 'HP', 'Lenovo', 'ASUS', 'Acer', 'MSI', 'Apple',
        
        // Rede
        'TP-Link', 'ASUS', 'Netgear', 'D-Link', 'Ubiquiti', 'Cisco',
    ],

    'garantias_padrao' => [
        'CPU' => 36,
        'GPU' => 24,
        'RAM' => 120, // 10 anos
        'SSD' => 60,
        'HDD' => 36,
        'Motherboard' => 36,
        'PSU' => 60,
        'Monitor' => 24,
        'Laptop' => 24,
        'Desktop' => 24,
        'Acessorios' => 12,
        'default' => 24
    ],

    'categorias_iva' => [
        'hardware' => 23.00,
        'software' => 23.00,
        'servicos' => 23.00,
        'instalacao' => 23.00,
    ]
];