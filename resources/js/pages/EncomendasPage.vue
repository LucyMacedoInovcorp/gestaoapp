<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
import { EncomendasService } from '@/data/encomendas'
import EncomendasTable from '@/components/EncomendasTable.vue'
import EncomendaForm from '@/components/EncomendaForm.vue'
import type { Encomenda, EncomendaFormData, EncomendaFilters } from '@/types/encomendas'
import { Plus, FileText, BarChart3, Search, X, Package, Truck } from 'lucide-vue-next'

// Estados
const encomendas = ref<Encomenda[]>([])
const todasEncomendas = ref<Encomenda[]>([]) // Lista completa sem filtros
const loading = ref(false)
const showForm = ref(false)
const showDeleteDialog = ref(false)
const currentEncomenda = ref<Encomenda | undefined>()
const searchQuery = ref('')

// Toast helper function
const toast = (options: { title: string; description: string; variant?: string }) => {
  console.log(`${options.variant === 'destructive' ? '❌' : '✅'} ${options.title}: ${options.description}`)
}

// Computed para encomendas filtradas
const encomendasFiltradas = computed(() => {
  if (!searchQuery.value) {
    return todasEncomendas.value
  }
  
  const query = searchQuery.value.toLowerCase()
  return todasEncomendas.value.filter(encomenda => {
    // Pesquisar por número da encomenda
    if (encomenda.numero.toLowerCase().includes(query)) {
      return true
    }
    
    // Pesquisar por nome do cliente
    if (encomenda.cliente?.nome?.toLowerCase().includes(query)) {
      return true
    }
    
    // Pesquisar por nome do fornecedor (se for encomenda de fornecedor)
    if (encomenda.fornecedor?.nome?.toLowerCase().includes(query)) {
      return true
    }
    
    // Pesquisar por observações
    if (encomenda.observacoes?.toLowerCase().includes(query)) {
      return true
    }
    
    return false
  })
})

// Watch para atualizar a lista filtrada
watch(() => searchQuery.value, () => {
  encomendas.value = encomendasFiltradas.value
}, { immediate: true })

// Função para limpar pesquisa
const clearSearch = () => {
  searchQuery.value = ''
}

// Funções
const loadEncomendas = async (filters?: EncomendaFilters) => {
  try {
    loading.value = true
    console.log('Iniciando carregamento de encomendas...')
    const response = await EncomendasService.getAll(filters)
    console.log('Resposta do EncomendasService.getAll:', response)
    
    todasEncomendas.value = response.data
    encomendas.value = encomendasFiltradas.value
    console.log('Encomendas carregadas:', todasEncomendas.value.length)
  } catch (error: any) {
    console.error('Erro ao carregar encomendas:', error)
    console.error('Detalhes do erro:', error.response?.data)
    console.error('Status do erro:', error.response?.status)
    encomendas.value = []
    
    toast({
      title: 'Erro',
      description: 'Erro ao carregar encomendas. Tente novamente.',
      variant: 'destructive',
    })
  } finally {
    loading.value = false
  }
}

const handleFormSubmit = async (data: EncomendaFormData) => {
  console.log('🔥🔥🔥 handleFormSubmit CHAMADO! 🔥🔥🔥')
  console.log('📋 Dados recebidos:', data)
  console.log('🎯 currentEncomenda.value:', currentEncomenda.value)
  console.log('🔍 Tipo de operação:', currentEncomenda.value ? 'EDITAR' : 'CRIAR')
  
  try {
    if (currentEncomenda.value) {
      // Editar
      console.log('✏️ Editando encomenda ID:', currentEncomenda.value.id)
      console.log('🚀 Chamando EncomendasService.update...')
      const resultado = await EncomendasService.update(currentEncomenda.value.id!, data)
      console.log('✅ Resultado da atualização:', resultado)
      toast({
        title: 'Sucesso',
        description: 'Encomenda atualizada com sucesso!',
      })
    } else {
      // Criar novo
      console.log('➕ Criando nova encomenda...')
      const resultado = await EncomendasService.create(data)
      console.log('✅ Encomenda criada:', resultado)
      toast({
        title: 'Sucesso',
        description: 'Encomenda criada com sucesso!',
      })
    }
    
    console.log('🔄 Recarregando lista de encomendas...')
    await loadEncomendas()
    showForm.value = false
    currentEncomenda.value = undefined
  } catch (error: any) {
    console.error('❌ Erro ao salvar encomenda:', error)
    console.error('📡 Resposta do servidor:', error.response?.data)
    console.error('📊 Status do erro:', error.response?.status)
    
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao salvar encomenda. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const handleView = (encomenda: Encomenda) => {
  console.log('👁️ Visualizar encomenda:', encomenda.numero)
  // TODO: Implementar modal de visualização ou navegação para página de detalhes
}

const handleEdit = async (encomenda: Encomenda) => {
  console.log('✏️ Editando encomenda:', encomenda.numero)
  console.log('📋 Dados da encomenda da listagem:', encomenda)
  console.log('📊 Linhas da encomenda da listagem:', encomenda.linhas)
  
  try {
    // Carregar a encomenda completa com todas as relações
    console.log('🔄 Carregando encomenda completa...')
    const encomendaCompleta = await EncomendasService.getById(encomenda.id!)
    
    if (encomendaCompleta) {
      console.log('✅ Encomenda completa carregada:', encomendaCompleta)
      console.log('📊 Linhas da encomenda completa:', encomendaCompleta.linhas)
      currentEncomenda.value = encomendaCompleta
    } else {
      console.warn('⚠️ Não foi possível carregar a encomenda completa, usando dados da listagem')
      currentEncomenda.value = encomenda
    }
    
    showForm.value = true
  } catch (error) {
    console.error('❌ Erro ao carregar encomenda para edição:', error)
    // Em caso de erro, usar os dados da listagem mesmo assim
    currentEncomenda.value = encomenda
    showForm.value = true
    
    toast({
      title: 'Aviso',
      description: 'Usando dados básicos da encomenda. Algumas informações podem estar incompletas.',
      variant: 'destructive'
    })
  }
}

const handleDelete = (encomenda: Encomenda) => {
  currentEncomenda.value = encomenda
  showDeleteDialog.value = true
}

const confirmDelete = async () => {
  if (!currentEncomenda.value) return

  try {
    await EncomendasService.delete(currentEncomenda.value.id!)
    toast({
      title: 'Sucesso',
      description: 'Encomenda eliminada com sucesso!',
    })
    await loadEncomendas()
  } catch (error: any) {
    console.error('Erro ao eliminar encomenda:', error)
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao eliminar encomenda. Tente novamente.',
      variant: 'destructive',
    })
  }
  
  showDeleteDialog.value = false
  currentEncomenda.value = undefined
}

const handleConvertToSupplier = async (encomenda: Encomenda) => {
  try {
    console.log('🔄 Convertendo para encomendas de fornecedor:', encomenda.numero)
    const encomendasFornecedor = await EncomendasService.converterParaFornecedor(encomenda.id!)
    
    toast({
      title: 'Sucesso',
      description: `${encomendasFornecedor.length} encomenda(s) de fornecedor criada(s) com sucesso!`,
    })
    
    await loadEncomendas()
  } catch (error: any) {
    console.error('Erro ao converter para encomendas de fornecedor:', error)
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao converter para encomendas de fornecedor.',
      variant: 'destructive',
    })
  }
}

const handleGeneratePdf = async (encomenda: Encomenda) => {
  try {
    console.log('📄 Gerando PDF da encomenda:', encomenda.numero)
    const pdfBlob = await EncomendasService.gerarPdf(encomenda.id!)
    
    // Criar URL para download
    const url = window.URL.createObjectURL(pdfBlob)
    const link = document.createElement('a')
    link.href = url
    link.download = `encomenda_${encomenda.numero}.pdf`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
    
    toast({
      title: 'Sucesso',
      description: 'PDF gerado com sucesso!',
    })
  } catch (error: any) {
    console.error('Erro ao gerar PDF:', error)
    toast({
      title: 'Erro',
      description: 'Erro ao gerar PDF. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const handleNewOrder = () => {
  currentEncomenda.value = undefined
  showForm.value = true
}

// Computed para estatísticas
const stats = computed(() => {
  const total = encomendas.value.length
  const rascunhos = encomendas.value.filter(e => e.estado === 'rascunho').length
  const fechadas = encomendas.value.filter(e => e.estado === 'fechado').length
  const normais = encomendas.value.filter(e => e.tipo === 'normal').length
  const fornecedores = encomendas.value.filter(e => e.tipo === 'fornecedor').length
  
  return {
    total,
    rascunhos,
    fechadas,
    normais,
    fornecedores
  }
})

// Lifecycle
onMounted(() => {
  loadEncomendas()
})
</script>

<template>
  <div class="container mx-auto p-6">
    <!-- Cabeçalho -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">Encomendas</h1>
      <p class="text-gray-600">Gerencie todas as encomendas do sistema</p>
    </div>

    <!-- Estatísticas -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Total</CardTitle>
          <BarChart3 class="h-4 w-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">{{ stats.total }}</div>
          <p class="text-xs text-muted-foreground">encomendas</p>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Rascunhos</CardTitle>
          <FileText class="h-4 w-4 text-yellow-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-yellow-600">{{ stats.rascunhos }}</div>
          <p class="text-xs text-muted-foreground">em edição</p>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Fechadas</CardTitle>
          <FileText class="h-4 w-4 text-green-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-green-600">{{ stats.fechadas }}</div>
          <p class="text-xs text-muted-foreground">finalizadas</p>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Normais</CardTitle>
          <Package class="h-4 w-4 text-blue-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-blue-600">{{ stats.normais }}</div>
          <p class="text-xs text-muted-foreground">clientes</p>
        </CardContent>
      </Card>

      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">Fornecedores</CardTitle>
          <Truck class="h-4 w-4 text-purple-500" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold text-purple-600">{{ stats.fornecedores }}</div>
          <p class="text-xs text-muted-foreground">fornecedores</p>
        </CardContent>
      </Card>
    </div>

    <!-- Barra de ações -->
    <div class="flex items-center justify-between mb-6">
      <!-- Pesquisa -->
      <div class="relative flex-1 max-w-sm">
        <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
        <Input
          v-model="searchQuery"
          placeholder="Pesquisar encomendas..."
          class="pl-8 pr-8"
        />
        <Button
          v-if="searchQuery"
          variant="ghost"
          size="sm"
          class="absolute right-1 top-1.5 h-6 w-6 p-0"
          @click="clearSearch"
        >
          <X class="h-3 w-3" />
        </Button>
      </div>

      <!-- Botão Nova Encomenda -->
      <Button @click="handleNewOrder" class="ml-4">
        <Plus class="mr-2 h-4 w-4" />
        Nova Encomenda
      </Button>
    </div>

    <!-- Tabela -->
    <Card>
      <CardContent class="p-0">
        <EncomendasTable
          :encomendas="encomendas"
          :loading="loading"
          @view="handleView"
          @edit="handleEdit"
          @delete="handleDelete"
          @convert-to-supplier="handleConvertToSupplier"
          @generate-pdf="handleGeneratePdf"
        />
      </CardContent>
    </Card>

    <!-- Modal do Formulário -->
    <Dialog v-model:open="showForm">
      <DialogContent class="max-w-4xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>
            {{ currentEncomenda ? 'Editar Encomenda' : 'Nova Encomenda' }}
          </DialogTitle>
          <DialogDescription>
            {{ currentEncomenda ? 'Edite os dados da encomenda' : 'Preencha os dados para criar uma nova encomenda' }}
          </DialogDescription>
        </DialogHeader>
        
        <EncomendaForm
          :encomenda="currentEncomenda"
          @submit="handleFormSubmit"
          @cancel="showForm = false"
        />
      </DialogContent>
    </Dialog>

    <!-- Modal de Confirmação de Exclusão -->
    <Dialog v-model:open="showDeleteDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Eliminar Encomenda</DialogTitle>
          <DialogDescription>
            Tem certeza que deseja eliminar a encomenda {{ currentEncomenda?.numero }}?
            Esta ação não pode ser desfeita.
          </DialogDescription>
        </DialogHeader>
        
        <DialogFooter>
          <Button
            variant="outline"
            @click="showDeleteDialog = false"
          >
            Cancelar
          </Button>
          <Button
            variant="destructive"
            @click="confirmDelete"
          >
            Eliminar
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </div>
</template>