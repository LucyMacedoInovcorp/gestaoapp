<script setup lang="ts">
import { ref, watch, computed, onMounted } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'

import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import {
  FormControl,
  FormField,
  FormItem,
  FormLabel,
  FormMessage,
} from '@/components/ui/form'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'

import { type PropostaFormData, type Proposta, type PropostaLinhaFormData, EstadoProposta } from '@/types/propostas'
import type { Entidade } from '@/types/entidades'
import { TipoEntidade } from '@/types/entidades'
import type { Artigo } from '@/types/artigos'
import { EntidadesService } from '@/data/entidades'
import { ArtigosService } from '@/data/artigos'
import { Plus, Trash2, Search } from 'lucide-vue-next'
import { toTypedSchema } from '@vee-validate/zod'
import { useForm } from 'vee-validate'
import * as z from 'zod'

// Props
interface Props {
  proposta?: Proposta
  onSubmit: (data: PropostaFormData) => Promise<void>
  onCancel: () => void
}

const props = withDefaults(defineProps<Props>(), {
  proposta: undefined
})

// Estados
const isSubmitting = ref(false)
const clientes = ref<Entidade[]>([])
const artigos = ref<Artigo[]>([])
const linhas = ref<PropostaLinhaFormData[]>([])
const searchArtigo = ref('')

// Schema de validação
const formSchema = toTypedSchema(z.object({
  cliente_id: z.string({ required_error: 'Cliente é obrigatório' }).min(1, 'Cliente é obrigatório'),
  data_proposta: z.string().min(1, 'Data da proposta é obrigatória'),
  validade: z.string().optional(),
  observacoes: z.string().optional(),
  estado: z.enum(['rascunho', 'fechado']).default('rascunho'),
}))

// Formulário
const form = useForm({
  validationSchema: formSchema,
  initialValues: {
    cliente_id: props.proposta?.cliente_id?.toString() || '',
    data_proposta: props.proposta?.data_proposta ? 
      (typeof props.proposta.data_proposta === 'string' ? 
        props.proposta.data_proposta : 
        props.proposta.data_proposta.toISOString().split('T')[0]) : 
      new Date().toISOString().split('T')[0],
    validade: props.proposta?.validade ? 
      (typeof props.proposta.validade === 'string' ? 
        props.proposta.validade : 
        props.proposta.validade.toISOString().split('T')[0]) : 
      new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
    observacoes: props.proposta?.observacoes || '',
    estado: props.proposta?.estado || 'rascunho',
  }
})

// Computed
const valorTotal = computed(() => {
  return linhas.value.reduce((total, linha) => {
    const subtotal = linha.quantidade * linha.preco_unitario
    const desconto = subtotal * ((linha.desconto_percentagem || 0) / 100)
    const subtotalComDesconto = subtotal - desconto
    const iva = subtotalComDesconto * 0.23 // IVA padrão 23%
    return total + subtotalComDesconto + iva
  }, 0)
})

const formIsValid = computed(() => {
  const values = form.values
  console.log('🔍 Validando formulário:', {
    cliente_id: values.cliente_id,
    data_proposta: values.data_proposta,
    linhas: linhas.value.length,
    isSubmitting: isSubmitting.value
  })
  
  return values.cliente_id && 
         values.data_proposta && 
         linhas.value.length > 0 && 
         !isSubmitting.value
})

const artigosFiltrados = computed(() => {
  if (!searchArtigo.value) return artigos.value.slice(0, 10)
  
  return artigos.value.filter(artigo => 
    artigo.referencia.toLowerCase().includes(searchArtigo.value.toLowerCase()) ||
    artigo.nome.toLowerCase().includes(searchArtigo.value.toLowerCase())
  ).slice(0, 10)
})

// Watchers
watch(() => props.proposta, (novaProposta) => {
  console.log('🔄 Props.proposta alterada:', novaProposta)
  
  if (novaProposta) {
    console.log('📝 Preparando dados para edição...')
    
    // Formatar datas corretamente
    const formatDate = (date: string | Date | undefined) => {
      if (!date) return ''
      
      if (typeof date === 'string') {
        // Se for string, assumir que está em formato ISO e extrair apenas a data
        return date.split('T')[0]
      }
      
      if (date instanceof Date) {
        return date.toISOString().split('T')[0]
      }
      
      return ''
    }
    
    const formValues = {
      cliente_id: novaProposta.cliente_id?.toString() || '',
      data_proposta: formatDate(novaProposta.data_proposta) || new Date().toISOString().split('T')[0],
      validade: formatDate(novaProposta.validade) || new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
      observacoes: novaProposta.observacoes || '',
    }
    
    console.log('🏢 Cliente ID:', novaProposta.cliente_id, 'Tipo:', typeof novaProposta.cliente_id)
    
    console.log('📋 Valores do formulário:', formValues)
    
    form.resetForm({
      values: formValues
    })
    
    // Carregar linhas da proposta
    const linhasFormatadas = novaProposta.linhas?.map(linha => ({
      artigo_id: linha.artigo_id,
      quantidade: linha.quantidade,
      preco_unitario: linha.preco_unitario,
      desconto_percentagem: linha.desconto_percentagem || 0,
      observacoes: linha.observacoes || ''
    })) || []
    
    console.log('📊 Linhas formatadas:', linhasFormatadas)
    linhas.value = linhasFormatadas
    
  } else {
    console.log('🆕 Nova proposta - resetando formulário')
    form.resetForm()
    linhas.value = []
  }
}, { immediate: true })

// Watch data_proposta para atualizar validade automaticamente
watch(() => form.values.data_proposta, (novaData) => {
  if (novaData && !props.proposta) { // Só auto-calcular para novas propostas
    const dataBase = new Date(novaData)
    const validadeAuto = new Date(dataBase.getTime() + 30 * 24 * 60 * 60 * 1000)
    form.setFieldValue('validade', validadeAuto.toISOString().split('T')[0])
  }
})

// Funções
const loadClientes = async () => {
  try {
    console.log('Carregando clientes...')
    const entidades = await EntidadesService.getAll()
    clientes.value = entidades.filter((entidade: Entidade) => 
      entidade.tipo.includes(TipoEntidade.CLIENTE)
    )
    console.log('Clientes carregados:', clientes.value.length)
  } catch (error) {
    console.error('Erro ao carregar clientes:', error)
    // Fallback para dados mock em caso de erro
    clientes.value = [
      { id: 1, nome: 'Cliente Exemplo 1', tipo: ['cliente'] },
      { id: 2, nome: 'Cliente Exemplo 2', tipo: ['cliente'] }
    ] as Entidade[]
  }
}

const loadArtigos = async () => {
  try {
    console.log('Carregando artigos...')
    const response = await ArtigosService.getAll()
    artigos.value = response.data  // ArtigosService.getAll() retorna ArtigoPaginationData com propriedade data
    console.log('Artigos carregados:', artigos.value.length)
  } catch (error) {
    console.error('Erro ao carregar artigos:', error)
    // Fallback para dados mock em caso de erro
    artigos.value = [
      { id: 1, referencia: 'ART001', nome: 'Artigo 1', preco: 10.50, ivaPercentagem: 23 },
      { id: 2, referencia: 'ART002', nome: 'Artigo 2', preco: 25.80, ivaPercentagem: 23 }
    ] as Artigo[]
  }
}

const adicionarLinha = () => {
  linhas.value.push({
    artigo_id: 0,
    quantidade: 1,
    preco_unitario: 0,
    desconto_percentagem: 0,
    observacoes: ''
  })
}

const removerLinha = (index: number) => {
  linhas.value.splice(index, 1)
}

const selecionarArtigo = (linha: PropostaLinhaFormData, artigo: Artigo) => {
  linha.artigo_id = artigo.id!
  linha.preco_unitario = artigo.preco
  searchArtigo.value = ''
}

const getArtigoNome = (artigoId: number) => {
  const artigo = artigos.value.find(a => a.id === artigoId)
  return artigo ? `${artigo.referencia} - ${artigo.nome}` : 'Artigo não encontrado'
}

const calcularLinhaTotal = (linha: PropostaLinhaFormData) => {
  const subtotal = linha.quantidade * linha.preco_unitario
  const desconto = subtotal * ((linha.desconto_percentagem || 0) / 100)
  const subtotalComDesconto = subtotal - desconto
  const iva = subtotalComDesconto * 0.23 // IVA padrão 23%
  return subtotalComDesconto + iva
}

const onSubmit = async (values: any) => {
  console.log('🚀 FORMULÁRIO DE PROPOSTA SUBMETIDO!')
  console.log('📝 Valores do formulário:', values)
  console.log('📋 Linhas:', linhas.value)
  console.log('🏢 Proposta atual:', props.proposta)
  console.log('⚙️ isSubmitting antes:', isSubmitting.value)
  
  try {
    isSubmitting.value = true
    console.log('⚙️ isSubmitting definido como true:', isSubmitting.value)
    
    if (!values.cliente_id || values.cliente_id === '' || parseInt(values.cliente_id) === 0) {
      throw new Error('É necessário selecionar um cliente')
    }
    
    if (linhas.value.length === 0) {
      throw new Error('É necessário adicionar pelo menos uma linha de artigo')
    }

    // Validar linhas
    for (let i = 0; i < linhas.value.length; i++) {
      const linha = linhas.value[i]
      if (!linha.artigo_id || linha.artigo_id === 0) {
        throw new Error(`Selecione um artigo para a linha ${i + 1}`)
      }
      if (linha.quantidade <= 0 || !Number.isInteger(linha.quantidade)) {
        throw new Error(`Quantidade deve ser um número inteiro maior que zero na linha ${i + 1}`)
      }
      if (linha.preco_unitario <= 0) {
        throw new Error(`Preço unitário deve ser maior que zero na linha ${i + 1}`)
      }
      const desconto = linha.desconto_percentagem || 0
      if (desconto < 0 || desconto > 100 || !Number.isInteger(desconto)) {
        throw new Error(`Desconto deve ser um número inteiro entre 0 e 100 na linha ${i + 1}`)
      }
    }
    
    const formData: PropostaFormData = {
      cliente_id: parseInt(values.cliente_id),
      data_proposta: values.data_proposta,
      validade: values.validade,
      observacoes: values.observacoes,
      estado: values.estado,
      linhas: linhas.value
    }
    
    console.log('📦 FormData final:', formData)
    
    console.log('🔄 Chamando props.onSubmit...')
    console.log('🎯 Função onSubmit:', typeof props.onSubmit)
    
    const resultado = await props.onSubmit(formData)
    
    console.log('✅ Proposta processada com sucesso!')
    console.log('📊 Resultado:', resultado)
  } catch (error: any) {
    console.error('❌ Erro no onSubmit da proposta:', error)
    alert(error.message || 'Erro ao processar proposta')
  } finally {
    isSubmitting.value = false
  }
}

const handleSubmitDirect = async () => {
  console.log('🎯 SUBMIT DIRETO CHAMADO!')
  const values = form.values
  console.log('📋 Valores diretos:', values)
  await onSubmit(values)
}

const handleCancel = () => {
  form.resetForm()
  linhas.value = []
  props.onCancel()
}

// Lifecycle
onMounted(() => {
  console.log('🚀 PropostaForm montado com proposta:', props.proposta)
  
  loadClientes()
  loadArtigos()
  
  // Se há uma proposta já definida, carregar seus dados
  if (props.proposta) {
    console.log('📥 Carregando proposta existente no mount')
    // O watcher já vai tratar o carregamento dos dados
  } else if (linhas.value.length === 0) {
    // Se não há linhas e é uma nova proposta, adicionar uma linha vazia
    console.log('➕ Adicionando linha vazia para nova proposta')
    adicionarLinha()
  }
})
</script>

<template>
  <form @submit.prevent="form.handleSubmit(onSubmit)" class="space-y-6">
    <!-- Dados principais -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Cliente -->
      <FormField v-slot="{ componentField }" name="cliente_id">
        <FormItem>
          <FormLabel>Cliente *</FormLabel>
          <Select v-bind="componentField">
            <FormControl>
              <SelectTrigger>
                <SelectValue placeholder="Selecione o cliente" />
              </SelectTrigger>
            </FormControl>
            <SelectContent>
              <SelectItem 
                v-for="cliente in clientes" 
                :key="cliente.id" 
                :value="cliente.id!.toString()"
              >
                {{ cliente.nome }}
              </SelectItem>
            </SelectContent>
          </Select>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Data da Proposta -->
      <FormField v-slot="{ componentField }" name="data_proposta">
        <FormItem>
          <FormLabel>Data da Proposta *</FormLabel>
          <FormControl>
            <Input v-bind="componentField" type="date" />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>

      <!-- Validade -->
      <FormField v-slot="{ componentField }" name="validade">
        <FormItem>
          <FormLabel>Validade</FormLabel>
          <FormControl>
            <Input v-bind="componentField" type="date" />
          </FormControl>
          <FormMessage />
        </FormItem>
      </FormField>
    </div>

    <!-- Observações -->
    <FormField v-slot="{ componentField }" name="observacoes">
      <FormItem>
        <FormLabel>Observações</FormLabel>
        <FormControl>
          <Textarea 
            v-bind="componentField" 
            placeholder="Observações da proposta..."
            rows="3"
          />
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Linhas dos Artigos -->
    <Card>
      <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-4">
        <CardTitle>Artigos</CardTitle>
        <Button type="button" @click="adicionarLinha" variant="outline" size="sm" class="gap-2">
          <Plus class="h-4 w-4" />
          Adicionar Linha
        </Button>
      </CardHeader>
      <CardContent class="pr-6">
        <div v-if="linhas.length === 0" class="text-center py-8 text-muted-foreground">
          Nenhum artigo adicionado. Clique em "Adicionar Linha" para começar.
        </div>
        
        <div v-else class="space-y-4">
          <div class="overflow-x-auto pr-2">
            <Table class="min-w-full">
              <TableHeader>
                <TableRow>
                  <TableHead class="min-w-[200px]">Artigo</TableHead>
                  <TableHead class="w-[80px]">Qtd</TableHead>
                  <TableHead class="w-[120px]">Preço Unit.</TableHead>
                  <TableHead class="w-[80px]">Desc. %</TableHead>
                  <TableHead class="w-[110px]">Total</TableHead>
                  <TableHead class="w-[50px]"></TableHead>
                </TableRow>
              </TableHeader>
            <TableBody>
              <TableRow v-for="(linha, index) in linhas" :key="index">
                <!-- Seleção de Artigo -->
                <TableCell>
                  <div v-if="linha.artigo_id && linha.artigo_id !== 0" class="text-sm">
                    {{ getArtigoNome(linha.artigo_id) }}
                    <Button 
                      type="button" 
                      @click="linha.artigo_id = 0" 
                      variant="ghost" 
                      size="sm"
                      class="ml-2 h-6 w-6 p-0"
                    >
                      <Search class="h-3 w-3" />
                    </Button>
                  </div>
                  <div v-else class="space-y-2">
                    <div class="flex gap-2">
                      <Input 
                        v-model="searchArtigo" 
                        placeholder="Procurar artigo..." 
                        class="text-sm"
                      />
                    </div>
                    <div v-if="searchArtigo" class="border rounded-md max-h-32 overflow-y-auto">
                      <div 
                        v-for="artigo in artigosFiltrados" 
                        :key="artigo.id"
                        @click="selecionarArtigo(linha, artigo)"
                        class="p-2 hover:bg-muted cursor-pointer text-sm border-b last:border-b-0"
                      >
                        <div class="font-medium">{{ artigo.referencia }}</div>
                        <div class="text-muted-foreground">{{ artigo.nome }}</div>
                        <div class="text-xs">€ {{ artigo.preco.toFixed(2) }}</div>
                      </div>
                    </div>
                  </div>
                </TableCell>

                <!-- Quantidade -->
                <TableCell>
                  <Input 
                    v-model.number="linha.quantidade" 
                    type="number" 
                    min="1" 
                    step="1"
                    class="text-sm w-full min-w-[70px]"
                  />
                </TableCell>

                <!-- Preço Unitário -->
                <TableCell>
                  <Input 
                    v-model.number="linha.preco_unitario" 
                    type="number" 
                    min="0" 
                    step="0.01"
                    class="text-sm w-full min-w-[110px]"
                  />
                </TableCell>

                <!-- Desconto % -->
                <TableCell>
                  <Input 
                    v-model.number="linha.desconto_percentagem" 
                    type="number" 
                    min="0" 
                    max="100" 
                    step="1"
                    class="text-sm w-full min-w-[70px]"
                  />
                </TableCell>

                <!-- Total da Linha -->
                <TableCell class="text-right font-medium">
                  € {{ calcularLinhaTotal(linha).toFixed(2) }}
                </TableCell>

                <!-- Ações -->
                <TableCell>
                  <Button 
                    type="button" 
                    @click="removerLinha(index)" 
                    variant="ghost" 
                    size="sm"
                    class="h-8 w-8 p-0 text-destructive hover:text-destructive"
                  >
                    <Trash2 class="h-4 w-4" />
                  </Button>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
          </div>

          <!-- Total Geral -->
          <div class="flex justify-end border-t pt-4">
            <div class="text-right">
              <div class="text-lg font-bold">
                Total: € {{ valorTotal.toFixed(2) }}
              </div>
              <div class="text-sm text-muted-foreground">
                IVA incluído (23%)
              </div>
            </div>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Estado da Proposta -->
    <FormField v-slot="{ componentField }" name="estado">
      <FormItem>
        <FormLabel>Estado da Proposta</FormLabel>
        <FormControl>
          <select 
            v-bind="componentField"
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
          >
            <option value="rascunho">Rascunho</option>
            <option value="fechado">Fechado</option>
          </select>
        </FormControl>
        <FormMessage />
      </FormItem>
    </FormField>

    <!-- Botões -->
    <div class="flex justify-end gap-2">
      <Button
        type="button"
        @click="handleCancel"
        variant="outline"
      >
        Cancelar
      </Button>
      <Button
        type="button"
        :disabled="isSubmitting"
        class="min-w-[100px]"
        @click="handleSubmitDirect"
      >
        <div v-if="isSubmitting" class="flex items-center gap-2">
          <div class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
          Salvando...
        </div>
        <span v-else>
          {{ proposta ? 'Atualizar' : 'Criar' }}
        </span>
      </Button>
    </div>
  </form>
</template>