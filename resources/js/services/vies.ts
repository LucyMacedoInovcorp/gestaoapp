import type { VIESResponse } from '@/types/entidades'

/**
 * Serviço para integração com a API VIES da União Europeia
 * Para validação de números de IVA/NIF
 */
export class VIESService {
  private static readonly VIES_API_URL = 'https://ec.europa.eu/taxation_customs/vies/rest-api/ms/'

  /**
   * Valida um NIF através da API VIES
   * @param countryCode Código do país (ex: PT, ES, FR)
   * @param vatNumber Número de IVA/NIF sem o código do país
   * @returns Promise com a resposta da API VIES
   */
  static async validateVAT(countryCode: string, vatNumber: string): Promise<VIESResponse> {
    try {
      const response = await fetch(`${this.VIES_API_URL}${countryCode}/vat/${vatNumber}`)
      
      if (!response.ok) {
        throw new Error(`Erro na API VIES: ${response.status}`)
      }

      const data = await response.json()
      
      return {
        valid: data.valid || false,
        countryCode: data.countryCode || countryCode,
        vatNumber: data.vatNumber || vatNumber,
        requestDate: data.requestDate || new Date().toISOString(),
        name: data.name || undefined,
        address: data.address || undefined
      }
    } catch (error) {
      console.error('Erro ao validar NIF via VIES:', error)
      
      // Retorna resposta padrão em caso de erro
      return {
        valid: false,
        countryCode,
        vatNumber,
        requestDate: new Date().toISOString()
      }
    }
  }

  /**
   * Extrai código do país e número do NIF
   * @param nif NIF completo (ex: PT123456789)
   * @returns Objeto com countryCode e vatNumber
   */
  static parseNIF(nif: string): { countryCode: string; vatNumber: string } {
    // Remove espaços e converte para maiúsculas
    const cleanNIF = nif.replace(/\s/g, '').toUpperCase()
    
    // Extrai as primeiras 2 letras como código do país
    const countryCode = cleanNIF.substring(0, 2)
    const vatNumber = cleanNIF.substring(2)
    
    return { countryCode, vatNumber }
  }

  /**
   * Valida formato básico do NIF (sem validação VIES)
   * @param nif NIF a validar
   * @returns true se o formato está correto
   */
  static validateNIFFormat(nif: string): boolean {
    // Remove espaços
    const cleanNIF = nif.replace(/\s/g, '')
    
    // Verifica se é um NIF português apenas numérico (9 dígitos)
    if (/^\d{9}$/.test(cleanNIF)) {
      return this.validatePortugueseNIF(cleanNIF)
    }
    
    // Verifica formato europeu com código de país
    // Deve ter pelo menos 4 caracteres (2 letras + 2 números mínimo)
    if (cleanNIF.length < 4) return false
    
    // Primeiros 2 caracteres devem ser letras
    const countryCode = cleanNIF.substring(0, 2)
    if (!/^[A-Za-z]{2}$/.test(countryCode)) return false
    
    // Resto deve ser apenas números
    const vatNumber = cleanNIF.substring(2)
    if (!/^\d+$/.test(vatNumber)) return false
    
    return true
  }

  /**
   * Valida NIF português (9 dígitos)
   * @param nif NIF português apenas com números
   * @returns true se é válido
   */
  static validatePortugueseNIF(nif: string): boolean {
    // Deve ter exatamente 9 dígitos
    if (!/^\d{9}$/.test(nif)) return false
    
    // Primeiro dígito deve ser 1, 2, 3, 5, 6, 7, 8 ou 9
    const firstDigit = parseInt(nif.charAt(0))
    if (![1, 2, 3, 5, 6, 7, 8, 9].includes(firstDigit)) return false
    
    // Algoritmo de validação do dígito de controlo
    let sum = 0
    for (let i = 0; i < 8; i++) {
      sum += parseInt(nif.charAt(i)) * (9 - i)
    }
    
    const remainder = sum % 11
    const checkDigit = remainder < 2 ? 0 : 11 - remainder
    
    return checkDigit === parseInt(nif.charAt(8))
  }

  /**
   * Formata o NIF para apresentação
   * @param nif NIF a formatar
   * @returns NIF formatado (ex: PT 123 456 789)
   */
  static formatNIF(nif: string): string {
    const cleanNIF = nif.replace(/\s/g, '').toUpperCase()
    
    if (cleanNIF.length < 4) return nif
    
    const countryCode = cleanNIF.substring(0, 2)
    const vatNumber = cleanNIF.substring(2)
    
    // Adiciona espaços a cada 3 dígitos
    const formattedVatNumber = vatNumber.replace(/(\d{3})/g, '$1 ').trim()
    
    return `${countryCode} ${formattedVatNumber}`
  }
}