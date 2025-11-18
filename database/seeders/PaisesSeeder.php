<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pais;

class PaisesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paises = [
            // Europa (principais países)
            ['nome' => 'Portugal', 'codigo_iso2' => 'PT', 'codigo_iso3' => 'PRT', 'codigo_numerico' => '620', 'continente' => 'Europa', 'ordem' => 1],
            ['nome' => 'Espanha', 'codigo_iso2' => 'ES', 'codigo_iso3' => 'ESP', 'codigo_numerico' => '724', 'continente' => 'Europa', 'ordem' => 2],
            ['nome' => 'França', 'codigo_iso2' => 'FR', 'codigo_iso3' => 'FRA', 'codigo_numerico' => '250', 'continente' => 'Europa', 'ordem' => 3],
            ['nome' => 'Alemanha', 'codigo_iso2' => 'DE', 'codigo_iso3' => 'DEU', 'codigo_numerico' => '276', 'continente' => 'Europa', 'ordem' => 4],
            ['nome' => 'Itália', 'codigo_iso2' => 'IT', 'codigo_iso3' => 'ITA', 'codigo_numerico' => '380', 'continente' => 'Europa', 'ordem' => 5],
            ['nome' => 'Reino Unido', 'codigo_iso2' => 'GB', 'codigo_iso3' => 'GBR', 'codigo_numerico' => '826', 'continente' => 'Europa', 'ordem' => 6],
            ['nome' => 'Holanda', 'codigo_iso2' => 'NL', 'codigo_iso3' => 'NLD', 'codigo_numerico' => '528', 'continente' => 'Europa', 'ordem' => 7],
            ['nome' => 'Bélgica', 'codigo_iso2' => 'BE', 'codigo_iso3' => 'BEL', 'codigo_numerico' => '056', 'continente' => 'Europa', 'ordem' => 8],
            ['nome' => 'Suíça', 'codigo_iso2' => 'CH', 'codigo_iso3' => 'CHE', 'codigo_numerico' => '756', 'continente' => 'Europa', 'ordem' => 9],
            ['nome' => 'Áustria', 'codigo_iso2' => 'AT', 'codigo_iso3' => 'AUT', 'codigo_numerico' => '040', 'continente' => 'Europa', 'ordem' => 10],
            
            // América
            ['nome' => 'Estados Unidos', 'codigo_iso2' => 'US', 'codigo_iso3' => 'USA', 'codigo_numerico' => '840', 'continente' => 'América do Norte', 'ordem' => 11],
            ['nome' => 'Canadá', 'codigo_iso2' => 'CA', 'codigo_iso3' => 'CAN', 'codigo_numerico' => '124', 'continente' => 'América do Norte', 'ordem' => 12],
            ['nome' => 'Brasil', 'codigo_iso2' => 'BR', 'codigo_iso3' => 'BRA', 'codigo_numerico' => '076', 'continente' => 'América do Sul', 'ordem' => 13],
            ['nome' => 'Argentina', 'codigo_iso2' => 'AR', 'codigo_iso3' => 'ARG', 'codigo_numerico' => '032', 'continente' => 'América do Sul', 'ordem' => 14],
            ['nome' => 'México', 'codigo_iso2' => 'MX', 'codigo_iso3' => 'MEX', 'codigo_numerico' => '484', 'continente' => 'América do Norte', 'ordem' => 15],
            
            // Ásia
            ['nome' => 'China', 'codigo_iso2' => 'CN', 'codigo_iso3' => 'CHN', 'codigo_numerico' => '156', 'continente' => 'Ásia', 'ordem' => 16],
            ['nome' => 'Japão', 'codigo_iso2' => 'JP', 'codigo_iso3' => 'JPN', 'codigo_numerico' => '392', 'continente' => 'Ásia', 'ordem' => 17],
            ['nome' => 'Coreia do Sul', 'codigo_iso2' => 'KR', 'codigo_iso3' => 'KOR', 'codigo_numerico' => '410', 'continente' => 'Ásia', 'ordem' => 18],
            ['nome' => 'Índia', 'codigo_iso2' => 'IN', 'codigo_iso3' => 'IND', 'codigo_numerico' => '356', 'continente' => 'Ásia', 'ordem' => 19],
            
            // África
            ['nome' => 'África do Sul', 'codigo_iso2' => 'ZA', 'codigo_iso3' => 'ZAF', 'codigo_numerico' => '710', 'continente' => 'África', 'ordem' => 20],
            ['nome' => 'Angola', 'codigo_iso2' => 'AO', 'codigo_iso3' => 'AGO', 'codigo_numerico' => '024', 'continente' => 'África', 'ordem' => 21],
            ['nome' => 'Moçambique', 'codigo_iso2' => 'MZ', 'codigo_iso3' => 'MOZ', 'codigo_numerico' => '508', 'continente' => 'África', 'ordem' => 22],
            
            // Oceania
            ['nome' => 'Austrália', 'codigo_iso2' => 'AU', 'codigo_iso3' => 'AUS', 'codigo_numerico' => '036', 'continente' => 'Oceania', 'ordem' => 23],
        ];

        foreach ($paises as $pais) {
            Pais::create($pais);
        }
    }
}
