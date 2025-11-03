<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import {
  Table,
  TableBody,
  TableCaption,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/components/ui/select'
import { Badge } from '@/components/ui/badge'

import { TipoEntidade, EstadoEntidade, type Entidade, type EntidadeFilters } from '@/types/entidades'
import { Search, Plus, Edit, Trash2, Eye } from 'lucide-vue-next'

// Props
interface Props {
  entidades: Entidade[]
  loading?: boolean
  tipoFiltro?: TipoEntidade // Filtro automático baseado no menu (Cliente ou Fornecedor)
  onAdd: () => void
  onEdit: (entidade: Entidade) => void
  onDelete: (entidade: Entidade) => void
  onView: (entidade: Entidade) => void
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
  tipoFiltro: undefined
})

// Estados
const filters = ref<EntidadeFilters>({
  tipo: props.tipoFiltro,
  search: ''
})
const currentPage = ref(1)
const itemsPerPage = 10

// Dados filtrados
const filteredEntidades = computed(() => {
  let result = [...props.entidades]
  
  // Filtro por tipo (se especificado)
  if (filters.value.tipo) {
    result = result.filter(entidade => entidade.tipo.includes(filters.value.tipo!))
  }
  
  // Filtro por estado
  if (filters.value.estado) {
    result = result.filter(entidade => entidade.estado === filters.value.estado)
  }
  
  // Filtro por pesquisa
  if (filters.value.search) {
    const searchTerm = filters.value.search.toLowerCase()
    result = result.filter(entidade => 
      entidade.nif.toLowerCase().includes(searchTerm) ||
      entidade.nome.toLowerCase().includes(searchTerm) ||
      entidade.email?.toLowerCase().includes(searchTerm) ||
      entidade.telefone?.includes(searchTerm) ||
      entidade.telemovel?.includes(searchTerm)
    )
  }
  
  return result
})

// Paginação
const totalItems = computed(() => filteredEntidades.value.length)
const totalPages = computed(() => Math.ceil(totalItems.value / itemsPerPage))
const paginatedEntidades = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return filteredEntidades.value.slice(start, end)
})

// Watchers
watch(() => props.tipoFiltro, (newTipo) => {
  filters.value.tipo = newTipo
  currentPage.value = 1
})

watch(() => filters.value, () => {
  currentPage.value = 1
}, { deep: true })

// Funções
const getTipoBadgeVariant = (tipos: TipoEntidade[]) => {
  if (tipos.includes(TipoEntidade.CLIENTE) && tipos.includes(TipoEntidade.FORNECEDOR)) {
    return 'secondary'
  }
  return tipos.includes(TipoEntidade.CLIENTE) ? 'default' : 'outline'
}

const getTipoLabel = (tipos: TipoEntidade[]) => {
  if (tipos.includes(TipoEntidade.CLIENTE) && tipos.includes(TipoEntidade.FORNECEDOR)) {
    return 'Cliente/Fornecedor'
  }
  if (tipos.includes(TipoEntidade.CLIENTE)) {
    return 'Cliente'
  }
  return 'Fornecedor'
}

const getEstadoBadgeVariant = (estado: EstadoEntidade) => {
  return estado === EstadoEntidade.ATIVO ? 'default' : 'destructive'
}

const formatNIF = (nif: string) => {
  // Formatar NIF para apresentação (PT 123 456 789)
  if (nif.length < 4) return nif
  const countryCode = nif.substring(0, 2)
  const vatNumber = nif.substring(2)
  const formattedVatNumber = vatNumber.replace(/(\d{3})/g, '$1 ').trim()
  return `${countryCode} ${formattedVatNumber}`
}

const goToPage = (page: number) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

const clearFilters = () => {
  filters.value = {
    tipo: props.tipoFiltro, // Manter o filtro de tipo se vier do menu
    search: ''
  }
}
</script>

<template>
  <div class="space-y-4">
    <!-- Cabeçalho e Filtros -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
      <div>
        <h2 class="text-2xl font-bold tracking-tight">
          {{ tipoFiltro === TipoEntidade.CLIENTE ? 'Clientes' : 
             tipoFiltro === TipoEntidade.FORNECEDOR ? 'Fornecedores' : 'Entidades' }}
        </h2>
        <p class="text-muted-foreground">
          Gerir {{ tipoFiltro === TipoEntidade.CLIENTE ? 'clientes' : 
                   tipoFiltro === TipoEntidade.FORNECEDOR ? 'fornecedores' : 'entidades' }} da empresa
        </p>
      </div>
      
      <Button @click="onAdd" class="flex items-center gap-2">
        <Plus class="h-4 w-4" />
        Nova Entidade
      </Button>
    </div>

    <!-- Filtros -->
    <div class="flex flex-col sm:flex-row gap-4">
      <div class="flex-1">
        <div class="relative">
          <Search class="absolute left-2 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input
            v-model="filters.search"
            placeholder="Pesquisar por NIF, nome, email ou telefone..."
            class="pl-8"
          />
        </div>
      </div>
      
      <!-- Filtro por tipo (apenas se não houver filtro fixo) -->
      <div v-if="!tipoFiltro" class="w-full sm:w-48">
        <Select 
          :model-value="filters.tipo || ''"
          @update:model-value="(value) => filters.tipo = value ? value as TipoEntidade : undefined"
        >
          <SelectTrigger>
            <SelectValue placeholder="Filtrar por tipo" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="">Todos os tipos</SelectItem>
            <SelectItem :value="TipoEntidade.CLIENTE">Cliente</SelectItem>
            <SelectItem :value="TipoEntidade.FORNECEDOR">Fornecedor</SelectItem>
          </SelectContent>
        </Select>
      </div>
      
      <!-- Filtro por estado -->
      <div class="w-full sm:w-48">
        <Select 
          :model-value="filters.estado || ''"
          @update:model-value="(value) => filters.estado = value ? value as EstadoEntidade : undefined"
        >
          <SelectTrigger>
            <SelectValue placeholder="Filtrar por estado" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="">Todos os estados</SelectItem>
            <SelectItem :value="EstadoEntidade.ATIVO">Ativo</SelectItem>
            <SelectItem :value="EstadoEntidade.INATIVO">Inativo</SelectItem>
          </SelectContent>
        </Select>
      </div>
      
      <Button variant="outline" @click="clearFilters">
        Limpar Filtros
      </Button>
    </div>

    <!-- Tabela -->
    <div class="rounded-md border">
      <Table>
        <TableCaption v-if="!loading && !paginatedEntidades.length">
          Nenhuma entidade encontrada.
        </TableCaption>
        <TableHeader>
          <TableRow>
            <TableHead>Tipo</TableHead>
            <TableHead>NIF</TableHead>
            <TableHead>Nome</TableHead>
            <TableHead>Telefone</TableHead>
            <TableHead>Telemóvel</TableHead>
            <TableHead>Website</TableHead>
            <TableHead>Email</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead class="text-right">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="loading">
            <TableCell colspan="9" class="text-center py-8">
              <div class="flex items-center justify-center">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-primary"></div>
                <span class="ml-2">Carregando...</span>
              </div>
            </TableCell>
          </TableRow>
          
          <TableRow v-else-if="!paginatedEntidades.length">
            <TableCell colspan="9" class="text-center py-8 text-muted-foreground">
              Nenhuma entidade encontrada.
            </TableCell>
          </TableRow>
          
          <TableRow v-else v-for="entidade in paginatedEntidades" :key="entidade.id">
            <TableCell>
              <Badge :variant="getTipoBadgeVariant(entidade.tipo)">
                {{ getTipoLabel(entidade.tipo) }}
              </Badge>
            </TableCell>
            <TableCell class="font-mono text-sm">
              {{ formatNIF(entidade.nif) }}
            </TableCell>
            <TableCell class="font-medium">{{ entidade.nome }}</TableCell>
            <TableCell>{{ entidade.telefone || '-' }}</TableCell>
            <TableCell>{{ entidade.telemovel || '-' }}</TableCell>
            <TableCell>
              <a 
                v-if="entidade.website" 
                :href="entidade.website" 
                target="_blank"
                class="text-blue-600 hover:text-blue-800 truncate max-w-32 block"
              >
                {{ entidade.website }}
              </a>
              <span v-else>-</span>
            </TableCell>
            <TableCell>
              <a 
                v-if="entidade.email" 
                :href="`mailto:${entidade.email}`"
                class="text-blue-600 hover:text-blue-800 truncate max-w-40 block"
              >
                {{ entidade.email }}
              </a>
              <span v-else>-</span>
            </TableCell>
            <TableCell>
              <Badge :variant="getEstadoBadgeVariant(entidade.estado)">
                {{ entidade.estado === EstadoEntidade.ATIVO ? 'Ativo' : 'Inativo' }}
              </Badge>
            </TableCell>
            <TableCell class="text-right">
              <div class="flex justify-end gap-2">
                <Button
                  variant="ghost"
                  size="sm"
                  @click="onView(entidade)"
                  class="h-8 w-8 p-0"
                >
                  <Eye class="h-4 w-4" />
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  @click="onEdit(entidade)"
                  class="h-8 w-8 p-0"
                >
                  <Edit class="h-4 w-4" />
                </Button>
                <Button
                  variant="ghost"
                  size="sm"
                  @click="onDelete(entidade)"
                  class="h-8 w-8 p-0 text-red-600 hover:text-red-800"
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
    <div v-if="totalPages > 1" class="flex items-center justify-between">
      <div class="text-sm text-muted-foreground">
        Mostrando {{ (currentPage - 1) * itemsPerPage + 1 }} a 
        {{ Math.min(currentPage * itemsPerPage, totalItems) }} de 
        {{ totalItems }} entidades
      </div>
      
      <div class="flex items-center gap-2">
        <Button
          variant="outline"
          size="sm"
          @click="goToPage(currentPage - 1)"
          :disabled="currentPage <= 1"
        >
          Anterior
        </Button>
        
        <div class="flex gap-1">
          <Button
            v-for="page in Math.min(totalPages, 5)"
            :key="page"
            variant="outline"
            size="sm"
            :class="{ 'bg-primary text-primary-foreground': page === currentPage }"
            @click="goToPage(page)"
          >
            {{ page }}
          </Button>
        </div>
        
        <Button
          variant="outline"
          size="sm"
          @click="goToPage(currentPage + 1)"
          :disabled="currentPage >= totalPages"
        >
          Próximo
        </Button>
      </div>
    </div>
  </div>
</template>