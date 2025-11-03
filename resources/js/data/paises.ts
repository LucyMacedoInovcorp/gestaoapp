import type { Pais } from '@/types/entidades'

/**
 * Lista de países da União Europeia e outros países comuns
 * Para uso na aplicação até ter integração com base de dados
 */
export const paisesData: Pais[] = [
  { id: 1, codigo: 'PT', nome: 'Portugal', ativo: true },
  { id: 2, codigo: 'ES', nome: 'Espanha', ativo: true },
  { id: 3, codigo: 'FR', nome: 'França', ativo: true },
  { id: 4, codigo: 'DE', nome: 'Alemanha', ativo: true },
  { id: 5, codigo: 'IT', nome: 'Itália', ativo: true },
  { id: 6, codigo: 'GB', nome: 'Reino Unido', ativo: true },
  { id: 7, codigo: 'NL', nome: 'Países Baixos', ativo: true },
  { id: 8, codigo: 'BE', nome: 'Bélgica', ativo: true },
  { id: 9, codigo: 'AT', nome: 'Áustria', ativo: true },
  { id: 10, codigo: 'CH', nome: 'Suíça', ativo: true },
  { id: 11, codigo: 'PL', nome: 'Polónia', ativo: true },
  { id: 12, codigo: 'CZ', nome: 'República Checa', ativo: true },
  { id: 13, codigo: 'HU', nome: 'Hungria', ativo: true },
  { id: 14, codigo: 'RO', nome: 'Roménia', ativo: true },
  { id: 15, codigo: 'BG', nome: 'Bulgária', ativo: true },
  { id: 16, codigo: 'HR', nome: 'Croácia', ativo: true },
  { id: 17, codigo: 'SI', nome: 'Eslovénia', ativo: true },
  { id: 18, codigo: 'SK', nome: 'Eslováquia', ativo: true },
  { id: 19, codigo: 'LT', nome: 'Lituânia', ativo: true },
  { id: 20, codigo: 'LV', nome: 'Letónia', ativo: true },
  { id: 21, codigo: 'EE', nome: 'Estónia', ativo: true },
  { id: 22, codigo: 'FI', nome: 'Finlândia', ativo: true },
  { id: 23, codigo: 'SE', nome: 'Suécia', ativo: true },
  { id: 24, codigo: 'DK', nome: 'Dinamarca', ativo: true },
  { id: 25, codigo: 'IE', nome: 'Irlanda', ativo: true },
  { id: 26, codigo: 'LU', nome: 'Luxemburgo', ativo: true },
  { id: 27, codigo: 'MT', nome: 'Malta', ativo: true },
  { id: 28, codigo: 'CY', nome: 'Chipre', ativo: true },
  { id: 29, codigo: 'GR', nome: 'Grécia', ativo: true },
  { id: 30, codigo: 'US', nome: 'Estados Unidos', ativo: true },
  { id: 31, codigo: 'CA', nome: 'Canadá', ativo: true },
  { id: 32, codigo: 'BR', nome: 'Brasil', ativo: true },
  { id: 33, codigo: 'MX', nome: 'México', ativo: true },
  { id: 34, codigo: 'AR', nome: 'Argentina', ativo: true },
  { id: 35, codigo: 'CL', nome: 'Chile', ativo: true },
  { id: 36, codigo: 'CO', nome: 'Colômbia', ativo: true },
  { id: 37, codigo: 'PE', nome: 'Peru', ativo: true },
  { id: 38, codigo: 'VE', nome: 'Venezuela', ativo: true },
  { id: 39, codigo: 'UY', nome: 'Uruguai', ativo: true },
  { id: 40, codigo: 'PY', nome: 'Paraguai', ativo: true },
  { id: 41, codigo: 'BO', nome: 'Bolívia', ativo: true },
  { id: 42, codigo: 'EC', nome: 'Equador', ativo: true },
  { id: 43, codigo: 'GY', nome: 'Guiana', ativo: true },
  { id: 44, codigo: 'SR', nome: 'Suriname', ativo: true },
  { id: 45, codigo: 'GF', nome: 'Guiana Francesa', ativo: true },
  { id: 46, codigo: 'FK', nome: 'Ilhas Malvinas', ativo: true },
  { id: 47, codigo: 'AU', nome: 'Austrália', ativo: true },
  { id: 48, codigo: 'NZ', nome: 'Nova Zelândia', ativo: true },
  { id: 49, codigo: 'JP', nome: 'Japão', ativo: true },
  { id: 50, codigo: 'CN', nome: 'China', ativo: true },
  { id: 51, codigo: 'IN', nome: 'Índia', ativo: true },
  { id: 52, codigo: 'RU', nome: 'Rússia', ativo: true },
  { id: 53, codigo: 'KR', nome: 'Coreia do Sul', ativo: true },
  { id: 54, codigo: 'TH', nome: 'Tailândia', ativo: true },
  { id: 55, codigo: 'SG', nome: 'Singapura', ativo: true },
  { id: 56, codigo: 'MY', nome: 'Malásia', ativo: true },
  { id: 57, codigo: 'ID', nome: 'Indonésia', ativo: true },
  { id: 58, codigo: 'PH', nome: 'Filipinas', ativo: true },
  { id: 59, codigo: 'VN', nome: 'Vietname', ativo: true },
  { id: 60, codigo: 'ZA', nome: 'África do Sul', ativo: true },
  { id: 61, codigo: 'EG', nome: 'Egito', ativo: true },
  { id: 62, codigo: 'MA', nome: 'Marrocos', ativo: true },
  { id: 63, codigo: 'TN', nome: 'Tunísia', ativo: true },
  { id: 64, codigo: 'DZ', nome: 'Argélia', ativo: true },
  { id: 65, codigo: 'LY', nome: 'Líbia', ativo: true },
  { id: 66, codigo: 'AO', nome: 'Angola', ativo: true },
  { id: 67, codigo: 'MZ', nome: 'Moçambique', ativo: true },
  { id: 68, codigo: 'CV', nome: 'Cabo Verde', ativo: true },
  { id: 69, codigo: 'GW', nome: 'Guiné-Bissau', ativo: true },
  { id: 70, codigo: 'ST', nome: 'São Tomé e Príncipe', ativo: true },
  { id: 71, codigo: 'TL', nome: 'Timor-Leste', ativo: true },
  { id: 72, codigo: 'MO', nome: 'Macau', ativo: true }
]

/**
 * Serviço para gestão de países
 */
export class PaisesService {
  /**
   * Obtém todos os países ativos
   */
  static getPaisesAtivos(): Pais[] {
    return paisesData.filter(pais => pais.ativo)
  }

  /**
   * Obtém país por ID
   */
  static getPaisById(id: number): Pais | undefined {
    return paisesData.find(pais => pais.id === id)
  }

  /**
   * Obtém país por código
   */
  static getPaisByCodigo(codigo: string): Pais | undefined {
    return paisesData.find(pais => pais.codigo.toLowerCase() === codigo.toLowerCase())
  }

  /**
   * Pesquisa países por nome
   */
  static searchPaises(term: string): Pais[] {
    const searchTerm = term.toLowerCase()
    return paisesData.filter(pais => 
      pais.ativo && (
        pais.nome.toLowerCase().includes(searchTerm) ||
        pais.codigo.toLowerCase().includes(searchTerm)
      )
    )
  }
}