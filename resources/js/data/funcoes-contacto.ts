import { type FuncaoContacto } from '@/types/contactos'

// Dados das funções pré-definidas
const funcoes: FuncaoContacto[] = [
  { id: 1, nome: 'Diretor Geral', descricao: 'Responsável pela gestão geral da empresa', ativo: true },
  { id: 2, nome: 'Diretor Comercial', descricao: 'Responsável pela área comercial', ativo: true },
  { id: 3, nome: 'Diretor Financeiro', descricao: 'Responsável pela área financeira', ativo: true },
  { id: 4, nome: 'Gerente', descricao: 'Gestão de departamento ou área específica', ativo: true },
  { id: 5, nome: 'Administrativo', descricao: 'Funções administrativas gerais', ativo: true },
  { id: 6, nome: 'Contabilista', descricao: 'Responsável pela contabilidade', ativo: true },
  { id: 7, nome: 'Técnico', descricao: 'Funções técnicas especializadas', ativo: true },
  { id: 8, nome: 'Comercial', descricao: 'Representante comercial ou vendedor', ativo: true },
  { id: 9, nome: 'Comprador', descricao: 'Responsável pelas compras', ativo: true },
  { id: 10, nome: 'Rececionista', descricao: 'Atendimento e receção', ativo: true },
  { id: 11, nome: 'Secretário/a', descricao: 'Assistente administrativo', ativo: true },
  { id: 12, nome: 'IT/Informática', descricao: 'Responsável pelos sistemas informáticos', ativo: true },
  { id: 13, nome: 'Recursos Humanos', descricao: 'Gestão de recursos humanos', ativo: true },
  { id: 14, nome: 'Marketing', descricao: 'Responsável por marketing e comunicação', ativo: true },
  { id: 15, nome: 'Operações', descricao: 'Gestão operacional', ativo: true },
  { id: 16, nome: 'Qualidade', descricao: 'Controlo e garantia de qualidade', ativo: true },
  { id: 17, nome: 'Logística', descricao: 'Gestão logística e distribuição', ativo: true },
  { id: 18, nome: 'Jurídico', descricao: 'Assessoria jurídica', ativo: true },
  { id: 19, nome: 'Consultor', descricao: 'Consultoria externa ou especializada', ativo: true },
  { id: 20, nome: 'Outro', descricao: 'Outras funções não especificadas', ativo: true }
]

export class FuncoesContactoService {
  static getFuncoesAtivas(): FuncaoContacto[] {
    return funcoes.filter(funcao => funcao.ativo)
  }

  static getFuncaoById(id: number): FuncaoContacto | undefined {
    return funcoes.find(funcao => funcao.id === id)
  }

  static getAllFuncoes(): FuncaoContacto[] {
    return [...funcoes]
  }

  static searchFuncoes(termo: string): FuncaoContacto[] {
    const termoLower = termo.toLowerCase()
    return funcoes.filter(funcao => 
      funcao.nome.toLowerCase().includes(termoLower) ||
      (funcao.descricao && funcao.descricao.toLowerCase().includes(termoLower))
    )
  }

  static adicionarFuncao(funcao: Omit<FuncaoContacto, 'id'>): FuncaoContacto {
    const novaFuncao: FuncaoContacto = {
      id: Math.max(...funcoes.map(f => f.id), 0) + 1,
      ...funcao
    }
    funcoes.push(novaFuncao)
    return novaFuncao
  }

  static atualizarFuncao(id: number, dadosAtualizados: Partial<FuncaoContacto>): FuncaoContacto | null {
    const index = funcoes.findIndex(funcao => funcao.id === id)
    if (index === -1) return null

    funcoes[index] = { ...funcoes[index], ...dadosAtualizados }
    return funcoes[index]
  }

  static desativarFuncao(id: number): boolean {
    const funcao = funcoes.find(f => f.id === id)
    if (funcao) {
      funcao.ativo = false
      return true
    }
    return false
  }
}