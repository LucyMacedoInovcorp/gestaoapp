<script setup lang="ts">
import { computed } from 'vue'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { Button } from '@/components/ui/button'
import { Badge } from '@/components/ui/badge'
import { Edit, Trash2, FileText, Package, Truck, ArrowRightLeft } from 'lucide-vue-next'

import type { Encomenda } from '@/types/encomendas'
import { EstadoEncomenda, TipoEncomenda } from '@/types/encomendas'

// Props
interface Props {
  encomendas: Encomenda[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false
})

// Emits
const emit = defineEmits<{
  view: [encomenda: Encomenda]
  edit: [encomenda: Encomenda]
  delete: [encomenda: Encomenda]
  convertToSupplier: [encomenda: Encomenda]
  generatePdf: [encomenda: Encomenda]
}>()

// Formatação
const formatCurrency = (value: number) => {
  return new Intl.NumberFormat('pt-PT', {
    style: 'currency',
    currency: 'EUR'
  }).format(value)
}

const formatDate = (date: string | Date) => {
  const dateObj = typeof date === 'string' ? new Date(date) : date
  return new Intl.DateTimeFormat('pt-PT').format(dateObj)
}

const getEstadoBadge = (estado: EstadoEncomenda) => {
  switch (estado) {
    case EstadoEncomenda.RASCUNHO:
      return { variant: 'secondary' as const, text: 'Rascunho' }
    case EstadoEncomenda.FECHADO:
      return { variant: 'default' as const, text: 'Fechado' }
    default:
      return { variant: 'outline' as const, text: estado }
  }
}

const getTipoBadge = (tipo: TipoEncomenda) => {
  switch (tipo) {
    case TipoEncomenda.NORMAL:
      return { variant: 'outline' as const, text: 'Normal', icon: Package }
    case TipoEncomenda.FORNECEDOR:
      return { variant: 'secondary' as const, text: 'Fornecedor', icon: Truck }
    default:
      return { variant: 'outline' as const, text: tipo, icon: Package }
  }
}

const isValidDate = (date: string | Date | null | undefined) => {
  if (!date) return false
  const dateObj = typeof date === 'string' ? new Date(date) : date
  return !isNaN(dateObj.getTime())
}

const getValidadeBadge = (validade: string | Date | null | undefined) => {
  if (!isValidDate(validade)) {
    return { variant: 'outline' as const, text: 'Sem validade' }
  }
  
  const validadeDate = typeof validade === 'string' ? new Date(validade) : validade!
  const hoje = new Date()
  const diasRestantes = Math.ceil((validadeDate.getTime() - hoje.getTime()) / (1000 * 60 * 60 * 24))
  
  if (diasRestantes < 0) {
    return { variant: 'destructive' as const, text: 'Expirada' }
  } else if (diasRestantes <= 7) {
    return { variant: 'destructive' as const, text: `${diasRestantes} dias` }
  } else if (diasRestantes <= 15) {
    return { variant: 'secondary' as const, text: `${diasRestantes} dias` }
  } else {
    return { variant: 'default' as const, text: `${diasRestantes} dias` }
  }
}

// Eventos
const handleEdit = (encomenda: Encomenda) => {
  console.log('✏️ Editar encomenda:', encomenda.numero)
  emit('edit', encomenda)
}

const handleDelete = (encomenda: Encomenda) => {
  console.log('🗑️ Excluir encomenda:', encomenda.numero)
  emit('delete', encomenda)
}

const handleGeneratePdf = (encomenda: Encomenda) => {
  console.log('📄 Gerar PDF da encomenda:', encomenda.numero)
  emit('generatePdf', encomenda)
}

const handleConvertToSupplier = (encomenda: Encomenda) => {
  const fornecedoresUnicos = new Set(
    encomenda.linhas?.filter(linha => linha.fornecedor_id).map(linha => linha.fornecedor?.nome || 'Fornecedor desconhecido') || []
  )
  
  const mensagem = `Converter a encomenda ${encomenda.numero} em encomendas de fornecedor?

Serão criadas ${fornecedoresUnicos.size} encomenda(s) separada(s) para:
${Array.from(fornecedoresUnicos).map(nome => `• ${nome}`).join('\n')}

Esta operação não pode ser desfeita.`
  
  if (!confirm(mensagem)) {
    return
  }
  
  console.log('🔄 Convertendo para encomendas de fornecedor:', encomenda.numero)
  emit('convertToSupplier', encomenda)
}

// Computed
const sortedEncomendas = computed(() => {
  return [...props.encomendas].sort((a, b) => {
    // Ordenar por número de encomenda (mais recente primeiro)
    return b.numero.localeCompare(a.numero, undefined, { numeric: true })
  })
})

// Verificar se pode converter para fornecedor
const canConvertToSupplier = (encomenda: Encomenda) => {
  return encomenda.estado === EstadoEncomenda.FECHADO && 
         encomenda.tipo === TipoEncomenda.NORMAL &&
         encomenda.linhas?.some(linha => linha.fornecedor_id)
}
</script>

<template>
  <div class="space-y-4">
    <!-- Loading skeleton -->
    <div v-if="loading" class="space-y-2">
      <div v-for="i in 5" :key="i" class="h-16 bg-muted rounded-md animate-pulse" />
    </div>

    <!-- Tabela -->
    <div v-else class="rounded-md border">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Número</TableHead>
            <TableHead>Data</TableHead>
            <TableHead>Validade</TableHead>
            <TableHead>Cliente/Fornecedor</TableHead>
            <TableHead class="text-right">Valor Total</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead>Tipo</TableHead>
            <TableHead class="w-[200px]">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="sortedEncomendas.length === 0">
            <TableCell :colspan="8" class="h-24 text-center text-muted-foreground">
              Nenhuma encomenda encontrada.
            </TableCell>
          </TableRow>
          
          <TableRow 
            v-for="encomenda in sortedEncomendas" 
            :key="encomenda.id"
            class="hover:bg-muted/50"
          >
            <!-- Número -->
            <TableCell class="font-medium">
              <div class="flex items-center gap-2">
                {{ encomenda.numero }}
                <Badge v-if="encomenda.tipo === TipoEncomenda.FORNECEDOR" variant="outline" class="text-xs">
                  EF
                </Badge>
              </div>
            </TableCell>

            <!-- Data -->
            <TableCell>
              {{ formatDate(encomenda.data_proposta) }}
            </TableCell>

            <!-- Validade -->
            <TableCell>
              <Badge :variant="getValidadeBadge(encomenda.validade).variant">
                {{ getValidadeBadge(encomenda.validade).text }}
              </Badge>
            </TableCell>

            <!-- Cliente/Fornecedor -->
            <TableCell>
              <div v-if="encomenda.tipo === TipoEncomenda.FORNECEDOR && encomenda.fornecedor">
                <div class="font-medium text-blue-600">{{ encomenda.fornecedor.nome }}</div>
                <div class="text-xs font-medium text-blue-500">📦 Fornecedor</div>
                <div v-if="encomenda.cliente?.nome" class="text-xs text-muted-foreground">
                  Cliente: {{ encomenda.cliente.nome }}
                </div>
              </div>
              <div v-else>
                <div class="font-medium">{{ encomenda.cliente?.nome || 'Cliente não encontrado' }}</div>
                <div class="text-xs text-muted-foreground">👤 Cliente</div>
                <div v-if="encomenda.cliente?.email" class="text-sm text-muted-foreground">
                  {{ encomenda.cliente.email }}
                </div>
              </div>
            </TableCell>

            <!-- Valor Total -->
            <TableCell class="text-right font-medium">
              {{ formatCurrency(encomenda.valor_total) }}
            </TableCell>

            <!-- Estado -->
            <TableCell>
              <Badge :variant="getEstadoBadge(encomenda.estado).variant">
                {{ getEstadoBadge(encomenda.estado).text }}
              </Badge>
            </TableCell>

            <!-- Tipo -->
            <TableCell>
              <Badge :variant="getTipoBadge(encomenda.tipo).variant" class="flex items-center gap-1 w-fit">
                <component :is="getTipoBadge(encomenda.tipo).icon" class="h-3 w-3" />
                {{ getTipoBadge(encomenda.tipo).text }}
              </Badge>
            </TableCell>

            <!-- Ações -->
            <TableCell @click.stop>
              <div class="flex gap-1">
                <Button 
                  v-if="encomenda.estado === EstadoEncomenda.RASCUNHO"
                  @click="handleEdit(encomenda)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Editar"
                >
                  <Edit class="h-4 w-4" />
                </Button>
                
                <Button 
                  @click="handleGeneratePdf(encomenda)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Gerar PDF"
                >
                  <FileText class="h-4 w-4" />
                </Button>
                
                <Button 
                  v-if="canConvertToSupplier(encomenda)"
                  @click="handleConvertToSupplier(encomenda)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Converter para Encomendas de Fornecedor"
                >
                  <ArrowRightLeft class="h-4 w-4" />
                </Button>
                
                <Button 
                  v-if="encomenda.estado === EstadoEncomenda.RASCUNHO"
                  @click="handleDelete(encomenda)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0 text-destructive hover:text-destructive"
                  title="Excluir"
                >
                  <Trash2 class="h-4 w-4" />
                </Button>
              </div>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>

    <!-- Informações adicionais -->
    <div v-if="!loading && sortedEncomendas.length > 0" class="text-sm text-muted-foreground text-center">
      Mostrando {{ sortedEncomendas.length }} encomenda{{ sortedEncomendas.length !== 1 ? 's' : '' }}
    </div>
  </div>
</template>