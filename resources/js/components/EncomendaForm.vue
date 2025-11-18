<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Textarea } from '@/components/ui/textarea'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { Plus, Trash2, Search } from 'lucide-vue-next'

import type { Encomenda, EncomendaFormData, EncomendaLinhaFormData } from '@/types/encomendas'
import { TipoEncomenda, EstadoEncomenda } from '@/types/encomendas'
import type { Entidade } from '@/types/entidades'
import type { Artigo } from '@/types/artigos'

// Services
import { EntidadesService } from '@/data/entidades'
import { ArtigosService } from '@/data/artigos'

// Props
interface Props {
  encomenda?: Encomenda
}

const props = defineProps<Props>()

// Emits
const emit = defineEmits<{
  submit: [data: EncomendaFormData]
  cancel: []
}>()

// Estado do formulário
const formData = ref<EncomendaFormData>({
  cliente_id: 0,
  data_proposta: new Date().toISOString().split('T')[0],
  validade: '',
  observacoes: '',
  tipo: TipoEncomenda.NORMAL,
  fornecedor_id: undefined,
  estado: EstadoEncomenda.RASCUNHO,
  linhas: []
})

// Estados dos selects
const clientes = ref<Entidade[]>([])
const fornecedores = ref<Entidade[]>([])
const artigos = ref<Artigo[]>([])
const loading = ref(false)

// Pesquisa de artigos para cada linha
const searchArtigo = ref<string[]>([])
const artigosFiltrados = computed(() => {
  return (index: number) => {
    const query = searchArtigo.value[index]
    if (!query) return artigos.value.slice(0, 10)
    
    const queryLower = query.toLowerCase()
    return artigos.value.filter(artigo => 
      artigo.referencia?.toLowerCase().includes(queryLower) ||
      artigo.nome?.toLowerCase().includes(queryLower)
    ).slice(0, 10)
  }
})

// Computeds
const valorTotal = computed(() => {
  return formData.value.linhas.reduce((total, linha) => {
    const subtotal = linha.quantidade * linha.preco_unitario
    const desconto = linha.desconto_percentagem ? (subtotal * linha.desconto_percentagem / 100) : 0
    const subtotalComDesconto = subtotal - desconto
    // Assumindo IVA de 23% para simplificar
    const iva = subtotalComDesconto * 0.23
    return total + subtotalComDesconto + iva
  }, 0)
})

const isFormValid = computed(() => {
  return formData.value.cliente_id > 0 &&
         formData.value.data_proposta &&
         formData.value.linhas.length > 0 &&
         formData.value.linhas.every(linha => 
           linha.artigo_id > 0 && 
           linha.quantidade > 0 && 
           linha.preco_unitario > 0
         )
})

// Métodos
const loadData = async () => {
  loading.value = true
  try {
    const [entidadesData, artigosData] = await Promise.all([
      EntidadesService.getAll(),
      ArtigosService.getAll()
    ])
    
    // Filtrar clientes e fornecedores
    clientes.value = entidadesData.filter(entidade => 
      entidade.tipo.includes('cliente' as any)
    )
    fornecedores.value = entidadesData.filter(entidade => 
      entidade.tipo.includes('fornecedor' as any)
    )
    artigos.value = artigosData.data
  } catch (error) {
    console.error('Erro ao carregar dados:', error)
  } finally {
    loading.value = false
  }
}

const initializeForm = () => {
  if (props.encomenda) {
    formData.value = {
      cliente_id: props.encomenda.cliente_id,
      data_proposta: typeof props.encomenda.data_proposta === 'string' 
        ? props.encomenda.data_proposta.split('T')[0]
        : new Date(props.encomenda.data_proposta).toISOString().split('T')[0],
      validade: props.encomenda.validade 
        ? (typeof props.encomenda.validade === 'string' 
          ? props.encomenda.validade.split('T')[0]
          : new Date(props.encomenda.validade).toISOString().split('T')[0])
        : '',
      observacoes: props.encomenda.observacoes || '',
      tipo: props.encomenda.tipo || TipoEncomenda.NORMAL,
      fornecedor_id: props.encomenda.fornecedor_id,
      estado: props.encomenda.estado || EstadoEncomenda.RASCUNHO,
      linhas: props.encomenda.linhas.map(linha => ({
        artigo_id: linha.artigo_id,
        fornecedor_id: linha.fornecedor_id,
        quantidade: linha.quantidade,
        preco_unitario: linha.preco_unitario,
        desconto_percentagem: linha.desconto_percentagem || 0,
        observacoes: linha.observacoes || ''
      }))
    }
    // Inicializar buscas vazias para cada linha existente
    searchArtigo.value = new Array(formData.value.linhas.length).fill('')
  } else {
    // Definir validade padrão para 30 dias
    const hoje = new Date()
    const validade = new Date(hoje.getTime() + 30 * 24 * 60 * 60 * 1000)
    formData.value.validade = validade.toISOString().split('T')[0]
  }
}

const adicionarLinha = () => {
  formData.value.linhas.push({
    artigo_id: 0,
    fornecedor_id: undefined,
    quantidade: 1,
    preco_unitario: 0,
    desconto_percentagem: 0,
    observacoes: ''
  })
  // Adicionar entrada para busca da nova linha
  searchArtigo.value.push('')
}

const removerLinha = (index: number) => {
  formData.value.linhas.splice(index, 1)
  searchArtigo.value.splice(index, 1)
}

const selecionarArtigo = (index: number, artigo: Artigo) => {
  formData.value.linhas[index].artigo_id = artigo.id!
  if (artigo.preco && artigo.preco > 0) {
    formData.value.linhas[index].preco_unitario = artigo.preco
  }
  searchArtigo.value[index] = ''
}

const limparSelecaoArtigo = (index: number) => {
  formData.value.linhas[index].artigo_id = 0
  searchArtigo.value[index] = ''
}

const calcularTotalLinha = (linha: EncomendaLinhaFormData) => {
  const subtotal = linha.quantidade * linha.preco_unitario
  const desconto = linha.desconto_percentagem ? (subtotal * linha.desconto_percentagem / 100) : 0
  const subtotalComDesconto = subtotal - desconto
  const iva = subtotalComDesconto * 0.23 // 23% IVA
  return subtotalComDesconto + iva
}

const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR'
  }).format(value)
}

const getArtigoLabel = (artigoId: number) => {
  const artigo = artigos.value.find(a => a.id === artigoId)
  return artigo ? `${artigo.referencia} - ${artigo.nome}` : 'Selecione um artigo'
}

const getFornecedorLabel = (fornecedorId: number | undefined) => {
  if (!fornecedorId) return 'Selecione um fornecedor'
  const fornecedor = fornecedores.value.find(f => f.id === fornecedorId)
  return fornecedor ? fornecedor.nome : 'Fornecedor não encontrado'
}

const handleSubmit = () => {
  if (!isFormValid.value) {
    console.warn('Formulário inválido')
    return
  }
  
  emit('submit', { ...formData.value })
}

const handleCancel = () => {
  emit('cancel')
}

// Lifecycle
onMounted(() => {
  loadData()
  initializeForm()
})

// Watch para reinicializar quando a encomenda mudar
watch(() => props.encomenda, () => {
  initializeForm()
}, { deep: true })
</script>

<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Dados Principais -->
    <Card>
      <CardHeader>
        <CardTitle>Dados da Encomenda</CardTitle>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Cliente -->
          <div class="space-y-2">
            <Label for="cliente">Cliente *</Label>
            <Select v-model="formData.cliente_id">
              <SelectTrigger>
                <SelectValue placeholder="Selecione um cliente" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem 
                  v-for="cliente in clientes" 
                  :key="cliente.id" 
                  :value="cliente.id || 0"
                >
                  {{ cliente.nome }}
                </SelectItem>
              </SelectContent>
            </Select>
          </div>

          <!-- Tipo -->
          <div class="space-y-2">
            <Label for="tipo">Tipo</Label>
            <Select v-model="formData.tipo">
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem :value="TipoEncomenda.NORMAL">Normal</SelectItem>
                <SelectItem :value="TipoEncomenda.FORNECEDOR">Fornecedor</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Estado da Encomenda -->
          <div class="space-y-2">
            <Label for="estado">Estado da Encomenda</Label>
            <select 
              v-model="formData.estado"
              class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
            >
              <option :value="EstadoEncomenda.RASCUNHO">Rascunho</option>
              <option :value="EstadoEncomenda.FECHADO">Fechado</option>
            </select>
          </div>
          
          <!-- Espaço vazio para manter grid balanceado -->
          <div></div>
        </div>

        <!-- Fornecedor (apenas para tipo fornecedor) -->
        <div v-if="formData.tipo === TipoEncomenda.FORNECEDOR" class="space-y-2">
          <Label for="fornecedor">Fornecedor *</Label>
          <Select v-model="formData.fornecedor_id">
            <SelectTrigger>
              <SelectValue placeholder="Selecione um fornecedor" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem 
                v-for="fornecedor in fornecedores" 
                :key="fornecedor.id" 
                :value="fornecedor.id || 0"
              >
                {{ fornecedor.nome }}
              </SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Data da Encomenda -->
          <div class="space-y-2">
            <Label for="data_proposta">Data da Encomenda *</Label>
            <Input
              id="data_proposta"
              v-model="formData.data_proposta"
              type="date"
              required
            />
          </div>

          <!-- Validade -->
          <div class="space-y-2">
            <Label for="validade">Validade</Label>
            <Input
              id="validade"
              v-model="formData.validade"
              type="date"
            />
          </div>
        </div>

        <!-- Observações -->
        <div class="space-y-2">
          <Label for="observacoes">Observações</Label>
          <Textarea
            id="observacoes"
            v-model="formData.observacoes"
            placeholder="Observações da encomenda"
            rows="3"
          />
        </div>
      </CardContent>
    </Card>

    <!-- Linhas da Encomenda -->
    <Card>
      <CardHeader class="flex flex-row items-center justify-between">
        <CardTitle>Artigos da Encomenda</CardTitle>
        <Button type="button" @click="adicionarLinha" size="sm">
          <Plus class="mr-2 h-4 w-4" />
          Adicionar Artigo
        </Button>
      </CardHeader>
      <CardContent>
        <div class="space-y-4">


          <!-- Lista de linhas -->
          <div v-if="formData.linhas.length === 0" class="text-center py-8 text-muted-foreground">
            Nenhum artigo adicionado. Clique em "Adicionar Artigo" para começar.
          </div>

          <div v-for="(linha, index) in formData.linhas" :key="index" class="border rounded-lg p-4 space-y-4">
            <div class="flex items-center justify-between">
              <h4 class="font-medium">Artigo {{ index + 1 }}</h4>
              <Button
                type="button"
                variant="ghost"
                size="sm"
                @click="removerLinha(index)"
                class="text-destructive hover:text-destructive"
              >
                <Trash2 class="h-4 w-4" />
              </Button>
            </div>

            <!-- Artigo -->
            <div class="space-y-2">
              <Label>Artigo *</Label>
              <div v-if="linha.artigo_id && linha.artigo_id !== 0" class="flex items-center gap-2 p-2 border rounded-md bg-muted">
                <span class="flex-1 text-sm">{{ getArtigoLabel(linha.artigo_id) }}</span>
                <Button 
                  type="button" 
                  @click="limparSelecaoArtigo(index)" 
                  variant="ghost" 
                  size="sm"
                  class="h-6 w-6 p-0"
                >
                  <Search class="h-3 w-3" />
                </Button>
              </div>
              <div v-else class="space-y-2">
                <Input 
                  v-model="searchArtigo[index]" 
                  placeholder="Pesquisar por referência ou nome..." 
                  class="text-sm"
                />
                <div v-if="searchArtigo[index]" class="border rounded-md max-h-32 overflow-y-auto bg-background">
                  <div 
                    v-for="artigo in artigosFiltrados(index)" 
                    :key="artigo.id"
                    @click="selecionarArtigo(index, artigo)"
                    class="p-2 hover:bg-muted cursor-pointer text-sm border-b last:border-b-0"
                  >
                    <div class="font-medium">{{ artigo.referencia }}</div>
                    <div class="text-muted-foreground">{{ artigo.nome }}</div>
                    <div class="text-xs">{{ formatCurrency(artigo.preco || 0) }}</div>
                  </div>
                  <div v-if="artigosFiltrados(index).length === 0" class="p-2 text-sm text-muted-foreground text-center">
                    Nenhum artigo encontrado
                  </div>
                </div>
              </div>
            </div>

            <!-- Fornecedor (apenas para encomendas normais) -->
            <div v-if="formData.tipo === TipoEncomenda.NORMAL" class="space-y-2">
              <Label>Fornecedor</Label>
              <Select v-model="linha.fornecedor_id">
                <SelectTrigger>
                  <SelectValue :placeholder="getFornecedorLabel(linha.fornecedor_id)" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem 
                    v-for="fornecedor in fornecedores" 
                    :key="fornecedor.id" 
                    :value="fornecedor.id || 0"
                  >
                    {{ fornecedor.nome }}
                  </SelectItem>
                </SelectContent>
              </Select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
              <!-- Quantidade -->
              <div class="space-y-2">
                <Label>Quantidade</Label>
                <Input
                  v-model.number="linha.quantidade"
                  type="number"
                  min="0.01"
                  step="0.01"
                  required
                />
              </div>

              <!-- Preço Unitário -->
              <div class="space-y-2">
                <Label>Preço Unit.</Label>
                <Input
                  v-model.number="linha.preco_unitario"
                  type="number"
                  min="0"
                  step="0.01"
                  required
                />
              </div>

              <!-- Desconto -->
              <div class="space-y-2">
                <Label>Desconto %</Label>
                <Input
                  v-model.number="linha.desconto_percentagem"
                  type="number"
                  min="0"
                  max="100"
                  step="0.01"
                />
              </div>

              <!-- Total da linha -->
              <div class="space-y-2">
                <Label>Total</Label>
                <div class="font-medium text-lg text-green-600">
                  {{ formatCurrency(calcularTotalLinha(linha)) }}
                </div>
              </div>
            </div>

            <!-- Observações da linha -->
            <div class="space-y-2">
              <Label>Observações</Label>
              <Input
                v-model="linha.observacoes"
                placeholder="Observações do artigo"
              />
            </div>
          </div>
        </div>
      </CardContent>
    </Card>

    <!-- Total -->
    <Card v-if="formData.linhas.length > 0">
      <CardContent class="pt-6">
        <div class="flex items-center justify-between text-lg font-bold">
          <span>Total da Encomenda:</span>
          <Badge variant="secondary" class="text-lg px-3 py-1">
            {{ formatCurrency(valorTotal) }}
          </Badge>
        </div>
      </CardContent>
    </Card>

    <!-- Ações -->
    <div class="flex items-center justify-end space-x-2">
      <Button type="button" variant="outline" @click="handleCancel">
        Cancelar
      </Button>
      <Button type="submit" :disabled="!isFormValid">
        {{ props.encomenda ? 'Atualizar' : 'Criar' }} Encomenda
      </Button>
    </div>
  </form>
</template>