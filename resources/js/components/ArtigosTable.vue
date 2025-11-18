<script setup lang="ts">
import { ref, computed } from 'vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import Badge from '@/components/ui/badge/Badge.vue'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'

import { type Artigo, EstadoArtigo } from '@/types/artigos'
import { 
  Plus, 
  Search, 
  Edit, 
  Trash2,
  ChevronLeft,
  ChevronRight,
  Image
} from 'lucide-vue-next'

// Props
interface Props {
  artigos: Artigo[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false
})

// Emits
const emit = defineEmits<{
  add: []
  edit: [artigo: Artigo]
  delete: [artigo: Artigo]
}>()

// Estados
const searchTerm = ref('')
const selectedEstado = ref<EstadoArtigo | 'todos'>('todos')
const currentPage = ref(1)
const itemsPerPage = ref(10)

// Computed
const filteredArtigos = computed(() => {
  let filtered = [...props.artigos]

  // Filtro por pesquisa
  if (searchTerm.value) {
    const search = searchTerm.value.toLowerCase()
    filtered = filtered.filter(artigo =>
      artigo.referencia?.toLowerCase().includes(search) ||
      artigo.nome?.toLowerCase().includes(search) ||
      artigo.descricao?.toLowerCase().includes(search)
    )
  }

  // Filtro por estado
  if (selectedEstado.value !== 'todos') {
    filtered = filtered.filter(artigo => artigo.estado === selectedEstado.value)
  }

  return filtered
})

const paginatedArtigos = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredArtigos.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredArtigos.value.length / itemsPerPage.value)
})

const startItem = computed(() => {
  return (currentPage.value - 1) * itemsPerPage.value + 1
})

const endItem = computed(() => {
  return Math.min(currentPage.value * itemsPerPage.value, filteredArtigos.value.length)
})

// Funções
const resetFilters = () => {
  searchTerm.value = ''
  selectedEstado.value = 'todos'
  currentPage.value = 1
}

const goToPage = (page: number) => {
  currentPage.value = page
}

const changeItemsPerPage = (perPage: any) => {
  if (perPage) {
    itemsPerPage.value = parseInt(String(perPage))
    currentPage.value = 1
  }
}

const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR'
  }).format(value)
}

const getEstadoBadgeVariant = (estado: EstadoArtigo) => {
  switch (estado) {
    case EstadoArtigo.ATIVO:
      return 'default'
    case EstadoArtigo.INATIVO:
      return 'secondary'
    default:
      return 'outline'
  }
}
</script>

<template>
  <div class="space-y-4">
    <!-- Cabeçalho e Filtros -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-2xl font-bold tracking-tight">Artigos</h2>
        <p class="text-muted-foreground">
          Gerir artigos do catálogo
        </p>
      </div>
      <Button @click="emit('add')" class="flex items-center gap-2">
        <Plus class="h-4 w-4" />
        Novo Artigo
      </Button>
    </div>

    <!-- Filtros -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
      <!-- Pesquisa -->
      <div class="flex-1">
        <div class="relative">
          <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input
            v-model="searchTerm"
            placeholder="Pesquisar artigos..."
            class="pl-8"
          />
        </div>
      </div>

      <!-- Filtro por Estado -->
      <div class="w-full sm:w-32">
        <Select 
          :model-value="selectedEstado"
          @update:model-value="(value) => selectedEstado = value as EstadoArtigo | 'todos'"
        >
          <SelectTrigger>
            <SelectValue placeholder="Filtrar por estado" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="todos">Todos</SelectItem>
            <SelectItem value="ativo">Ativo</SelectItem>
            <SelectItem value="inativo">Inativo</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Limpar Filtros -->
      <Button 
        variant="outline" 
        @click="resetFilters"
        v-show="searchTerm || selectedEstado !== 'todos'"
      >
        Limpar Filtros
      </Button>
    </div>

    <!-- Tabela -->
    <div class="border rounded-lg">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead class="w-[100px]">Referência</TableHead>
            <TableHead class="w-[80px]">Foto</TableHead>
            <TableHead>Nome</TableHead>
            <TableHead class="max-w-[300px]">Descrição</TableHead>
            <TableHead class="text-right">Preço</TableHead>
            <TableHead class="w-[100px]">Estado</TableHead>
            <TableHead class="text-right w-[120px]">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="loading">
            <TableCell colspan="7" class="text-center py-8">
              <div class="flex items-center justify-center">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
                <span class="ml-2">A carregar artigos...</span>
              </div>
            </TableCell>
          </TableRow>
          
          <TableRow v-else-if="paginatedArtigos.length === 0">
            <TableCell colspan="7" class="text-center py-8 text-muted-foreground">
              {{ searchTerm || selectedEstado !== 'todos' 
                 ? 'Nenhum artigo encontrado com os filtros aplicados.' 
                 : 'Nenhum artigo registado.' }}
            </TableCell>
          </TableRow>

          <TableRow v-else v-for="artigo in paginatedArtigos" :key="artigo.id">
            <TableCell class="font-medium">{{ artigo.referencia }}</TableCell>
            <TableCell>
              <div class="w-12 h-12 bg-muted rounded-md flex items-center justify-center overflow-hidden">
                <img 
                  v-if="artigo.fotoUrl" 
                  :src="artigo.fotoUrl" 
                  :alt="artigo.nome"
                  class="w-full h-full object-cover"
                />
                <Image v-else class="h-6 w-6 text-muted-foreground" />
              </div>
            </TableCell>
            <TableCell>{{ artigo.nome }}</TableCell>
            <TableCell class="max-w-[300px] truncate">
              <span :title="artigo.descricao">{{ artigo.descricao || '-' }}</span>
            </TableCell>
            <TableCell class="text-right">
              <div class="space-y-1">
                <div class="font-medium">{{ formatCurrency(artigo.preco) }}</div>
                <div class="text-xs text-muted-foreground">
                  IVA {{ artigo.ivaPercentagem }}%
                </div>
              </div>
            </TableCell>
            <TableCell>
              <Badge :variant="getEstadoBadgeVariant(artigo.estado)">
                {{ artigo.estado === 'ativo' ? 'Ativo' : 'Inativo' }}
              </Badge>
            </TableCell>
            <TableCell>
              <div class="flex items-center justify-end gap-2">
                <Button
                  variant="ghost"
                  size="sm"
                  @click="emit('edit', artigo)"
                  class="h-8 w-8 p-0"
                >
                  <Edit class="h-4 w-4" />
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  @click="emit('delete', artigo)"
                  class="h-8 w-8 p-0 text-red-600 hover:text-red-700 hover:bg-red-50"
                >
                  <Trash2 class="h-4 w-4" />
                </Button>
              </div>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <!-- Paginação -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex items-center gap-2">
        <span class="text-sm text-muted-foreground">
          Mostrando {{ startItem }} a {{ endItem }} de {{ filteredArtigos.length }} resultados
        </span>
        
        <Select :model-value="itemsPerPage.toString()" @update:model-value="changeItemsPerPage">
          <SelectTrigger class="w-20">
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="10">10</SelectItem>
            <SelectItem value="20">20</SelectItem>
            <SelectItem value="50">50</SelectItem>
          </SelectContent>
        </Select>
        
        <span class="text-sm text-muted-foreground">por página</span>
      </div>

      <div class="flex items-center gap-2">
        <Button
          variant="outline"
          size="sm"
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage === 1"
        >
          <ChevronLeft class="h-4 w-4" />
        </Button>
        
        <span class="text-sm">
          Página {{ currentPage }} de {{ totalPages }}
        </span>
        
        <Button
          variant="outline"
          size="sm"
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage === totalPages"
        >
          <ChevronRight class="h-4 w-4" />
        </Button>
      </div>
    </div>
  </div>
</template>