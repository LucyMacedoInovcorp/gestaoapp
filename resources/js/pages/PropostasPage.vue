<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog'
// import { useToast } from '@/components/ui/toast/use-toast'
import { PropostasService } from '@/data/propostas'
import PropostasTable from '@/components/PropostasTable.vue'
import PropostaForm from '@/components/PropostaForm.vue'
import type { Proposta, PropostaFormData, PropostaFilters } from '@/types/propostas'
import { Plus, FileText, BarChart3, Search, X } from 'lucide-vue-next'

// Estados
const propostas = ref<Proposta[]>([])
const todasPropostas = ref<Proposta[]>([]) // Lista completa sem filtros
const loading = ref(false)
const showForm = ref(false)
const showDeleteDialog = ref(false)
const currentProposta = ref<Proposta | undefined>()
const searchQuery = ref('')

// Toast helper function
const toast = (options: { title: string; description: string; variant?: string }) => {
  console.log(`${options.variant === 'destructive' ? '❌' : '✅'} ${options.title}: ${options.description}`)
}

// Computed para propostas filtradas
const propostasFiltradas = computed(() => {
  if (!searchQuery.value) {
    return todasPropostas.value
  }
  
  const query = searchQuery.value.toLowerCase()
  return todasPropostas.value.filter(proposta => {
    // Pesquisar por número da proposta
    if (proposta.numero.toLowerCase().includes(query)) {
      return true
    }
    
    // Pesquisar por nome do cliente
    if (proposta.cliente?.nome?.toLowerCase().includes(query)) {
      return true
    }
    
    // Pesquisar por observações
    if (proposta.observacoes?.toLowerCase().includes(query)) {
      return true
    }
    
    return false
  })
})

// Watch para atualizar a lista filtrada
watch(() => searchQuery.value, () => {
  propostas.value = propostasFiltradas.value
}, { immediate: true })

// Função para limpar pesquisa
const clearSearch = () => {
  searchQuery.value = ''
}

// Funções
const loadPropostas = async (filters?: PropostaFilters) => {
  try {
    loading.value = true
    console.log('Iniciando carregamento de propostas...')
    const response = await PropostasService.getAll(filters)
    console.log('Resposta do PropostasService.getAll:', response)
    
    // PropostasService.getAll retorna PropostaPaginationData com propriedade data
    todasPropostas.value = response.data
    propostas.value = propostasFiltradas.value
    console.log('Propostas carregadas:', todasPropostas.value.length)
  } catch (error: any) {
    console.error('Erro ao carregar propostas:', error)
    console.error('Detalhes do erro:', error.response?.data)
    console.error('Status do erro:', error.response?.status)
    propostas.value = []
    
    toast({
      title: 'Erro',
      description: 'Erro ao carregar propostas. Tente novamente.',
      variant: 'destructive',
    })
  } finally {
    loading.value = false
  }
}

const handleFormSubmit = async (data: PropostaFormData) => {
  console.log('🔥🔥🔥 handleFormSubmit CHAMADO! 🔥🔥🔥')
  console.log('📋 Dados recebidos:', data)
  console.log('🎯 currentProposta.value:', currentProposta.value)
  console.log('🔍 Tipo de operação:', currentProposta.value ? 'EDITAR' : 'CRIAR')
  
  try {
    if (currentProposta.value) {
      // Editar
      console.log('✏️ Editando proposta ID:', currentProposta.value.id)
      console.log('🚀 Chamando PropostasService.update...')
      const resultado = await PropostasService.update(currentProposta.value.id!, data)
      console.log('✅ Resultado da atualização:', resultado)
      toast({
        title: 'Sucesso',
        description: 'Proposta atualizada com sucesso!',
      })
    } else {
      // Criar novo
      console.log('➕ Criando nova proposta...')
      const resultado = await PropostasService.create(data)
      console.log('✅ Proposta criada:', resultado)
      toast({
        title: 'Sucesso',
        description: 'Proposta criada com sucesso!',
      })
    }
    
    console.log('🔄 Recarregando lista de propostas...')
    await loadPropostas()
    showForm.value = false
    currentProposta.value = undefined
  } catch (error: any) {
    console.error('❌ Erro ao salvar proposta:', error)
    console.error('📡 Resposta do servidor:', error.response?.data)
    console.error('📊 Status do erro:', error.response?.status)
    
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao salvar proposta. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const handleView = (proposta: Proposta) => {
  console.log('👁️ Visualizar proposta:', proposta.numero)
  // TODO: Implementar modal de visualização ou navegação para página de detalhes
}

const handleEdit = async (proposta: Proposta) => {
  console.log('✏️ Editando proposta:', proposta.numero)
  console.log('📋 Dados da proposta da listagem:', proposta)
  console.log('📊 Linhas da proposta da listagem:', proposta.linhas)
  
  try {
    // Carregar a proposta completa com todas as relações
    console.log('🔄 Carregando proposta completa...')
    const propostaCompleta = await PropostasService.getById(proposta.id!)
    
    if (propostaCompleta) {
      console.log('✅ Proposta completa carregada:', propostaCompleta)
      console.log('📊 Linhas da proposta completa:', propostaCompleta.linhas)
      currentProposta.value = propostaCompleta
    } else {
      console.warn('⚠️ Não foi possível carregar a proposta completa, usando dados da listagem')
      currentProposta.value = proposta
    }
    
    showForm.value = true
  } catch (error) {
    console.error('❌ Erro ao carregar proposta para edição:', error)
    // Em caso de erro, usar os dados da listagem mesmo assim
    currentProposta.value = proposta
    showForm.value = true
    
    toast({
      title: 'Aviso',
      description: 'Usando dados básicos da proposta. Algumas informações podem estar incompletas.',
      variant: 'destructive'
    })
  }
}

const handleDelete = (proposta: Proposta) => {
  currentProposta.value = proposta
  showDeleteDialog.value = true
}

const confirmDelete = async () => {
  if (!currentProposta.value) return

  try {
    await PropostasService.delete(currentProposta.value.id!)
    toast({
      title: 'Sucesso',
      description: 'Proposta eliminada com sucesso!',
    })
    await loadPropostas()
  } catch (error: any) {
    console.error('Erro ao eliminar proposta:', error)
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao eliminar proposta. Tente novamente.',
      variant: 'destructive',
    })
  } finally {
    showDeleteDialog.value = false
    currentProposta.value = undefined
  }
}

const handleCloseProposta = async (proposta: Proposta) => {
  try {
    console.log('🚀 Iniciando fechamento da proposta:', proposta.numero, 'ID:', proposta.id)
    const resultado = await PropostasService.fecharProposta(proposta.id!)
    console.log('📝 Resposta da API:', resultado)
    toast({
      title: 'Sucesso',
      description: 'Proposta fechada com sucesso!',
    })
    console.log('✅ Proposta fechada, recarregando lista...')
    await loadPropostas()
    console.log('🔄 Lista recarregada')
  } catch (error: any) {
    console.error('❌ Erro ao fechar proposta:', error)
    console.error('❌ Response data:', error.response?.data)
    console.error('❌ Status:', error.response?.status)
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao fechar proposta. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const handleConvertToOrder = async (proposta: Proposta) => {
  try {
    await PropostasService.converterParaEncomenda(proposta.id!)
    toast({
      title: 'Sucesso',
      description: 'Proposta convertida em encomenda com sucesso!',
    })
    // Recarregar dados para mostrar a atualização
    await loadPropostas()
  } catch (error: any) {
    console.error('Erro ao converter proposta:', error)
    toast({
      title: 'Erro',
      description: error.response?.data?.message || 'Erro ao converter proposta. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const handleGeneratePdf = async (proposta: Proposta) => {
  try {
    const blob = await PropostasService.gerarPdf(proposta.id!)
    
    // Criar URL do blob e fazer download
    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.download = `proposta-${proposta.numero}.pdf`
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
      description: error.response?.data?.message || 'Erro ao gerar PDF. Tente novamente.',
      variant: 'destructive',
    })
  }
}

const openNewForm = () => {
  currentProposta.value = undefined
  showForm.value = true
}

const handleCancel = () => {
  showForm.value = false
  currentProposta.value = undefined
}

// Lifecycle
onMounted(() => {
  loadPropostas()
})
</script>

<template>
  <div class="space-y-6">
    <!-- Cabeçalho -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold tracking-tight">Propostas</h1>
        <p class="text-muted-foreground">
          Propostas comerciais de hardware tecnológico
        </p>
      </div>
      <Button @click="openNewForm" class="gap-2">
        <Plus class="h-4 w-4" />
        Nova Proposta
      </Button>
    </div>

    <!-- Campo de Pesquisa -->
    <Card>
      <CardContent class="p-4">
        <div class="relative">
          <Search class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-muted-foreground" />
          <Input
            v-model="searchQuery"
            placeholder="Pesquisar propostas por número, cliente ou observações..."
            class="pl-10 pr-10"
          />
          <Button
            v-if="searchQuery"
            @click="clearSearch"
            variant="ghost"
            size="sm"
            class="absolute right-1 top-1/2 transform -translate-y-1/2 h-8 w-8 p-0"
          >
            <X class="h-4 w-4" />
          </Button>
        </div>
        <div v-if="searchQuery" class="mt-2 text-sm text-muted-foreground">
          {{ propostas.length }} de {{ todasPropostas.length }} propostas encontradas
        </div>
      </CardContent>
    </Card>

    <!-- Cards de estatísticas rápidas -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">
            Total de Propostas
          </CardTitle>
          <FileText class="h-4 w-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">{{ todasPropostas.length }}</div>
          <div v-if="searchQuery" class="text-xs text-muted-foreground">
            ({{ propostas.length }} filtradas)
          </div>
        </CardContent>
      </Card>
      
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">
            Em Rascunho
          </CardTitle>
          <BarChart3 class="h-4 w-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">
            {{ todasPropostas.filter(p => p.estado === 'rascunho').length }}
          </div>
          <div v-if="searchQuery" class="text-xs text-muted-foreground">
            ({{ propostas.filter(p => p.estado === 'rascunho').length }} filtradas)
          </div>
        </CardContent>
      </Card>
      
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">
            Fechadas
          </CardTitle>
          <BarChart3 class="h-4 w-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">
            {{ todasPropostas.filter(p => p.estado === 'fechado').length }}
          </div>
          <div v-if="searchQuery" class="text-xs text-muted-foreground">
            ({{ propostas.filter(p => p.estado === 'fechado').length }} filtradas)
          </div>
        </CardContent>
      </Card>
      
      <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
          <CardTitle class="text-sm font-medium">
            Valor Total
          </CardTitle>
          <BarChart3 class="h-4 w-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
          <div class="text-2xl font-bold">
            € {{ todasPropostas.reduce((sum, p) => sum + (p.valor_total || 0), 0).toFixed(2) }}
          </div>
          <div v-if="searchQuery" class="text-xs text-muted-foreground">
            (€ {{ propostas.reduce((sum, p) => sum + (p.valor_total || 0), 0).toFixed(2) }} filtradas)
          </div>
        </CardContent>
      </Card>
    </div>

    <!-- Tabela -->
    <Card>
      <CardHeader>
        <CardTitle>Listagem de Propostas</CardTitle>
        <CardDescription>
          Visualize e gerencie todas as suas propostas
        </CardDescription>
      </CardHeader>
      <CardContent>
        <PropostasTable
          :propostas="propostas"
          :is-loading="loading"
          @view="handleView"
          @edit="handleEdit"
          @delete="handleDelete"
          @convert-to-order="handleConvertToOrder"
          @generate-pdf="handleGeneratePdf"
          @close-proposta="handleCloseProposta"
        />
      </CardContent>
    </Card>

    <!-- Modal do Formulário -->
    <Dialog v-model:open="showForm">
      <DialogContent class="max-w-6xl w-[95vw] max-h-[95vh] overflow-hidden flex flex-col">
        <DialogHeader class="flex-shrink-0">
          <DialogTitle>
            {{ currentProposta ? 'Editar Proposta' : 'Nova Proposta' }}
          </DialogTitle>
          <DialogDescription>
            {{ currentProposta 
              ? 'Atualize os dados da proposta abaixo.' 
              : 'Preencha os dados para criar uma nova proposta.' 
            }}
          </DialogDescription>
        </DialogHeader>

        <div class="flex-1 overflow-y-auto p-1">
          <PropostaForm
            :proposta="currentProposta"
            :on-submit="handleFormSubmit"
            :on-cancel="handleCancel"
          />
        </div>
      </DialogContent>
    </Dialog>

    <!-- Dialog de Confirmação de Exclusão -->
    <Dialog v-model:open="showDeleteDialog">
      <DialogContent>
        <DialogHeader>
          <DialogTitle>Confirmar Eliminação</DialogTitle>
          <DialogDescription>
            Tem certeza que deseja eliminar a proposta "{{ currentProposta?.numero }}"? 
            Esta ação não pode ser desfeita.
          </DialogDescription>
        </DialogHeader>
        <DialogFooter>
          <Button variant="outline" @click="showDeleteDialog = false">
            Cancelar
          </Button>
          <Button variant="destructive" @click="confirmDelete">
            Eliminar
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </div>
</template>