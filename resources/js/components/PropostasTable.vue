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
import { Edit, Trash2, FileText, ShoppingCart, CheckCircle, ExternalLink, Check } from 'lucide-vue-next'

import type { Proposta } from '@/types/propostas'
import { EstadoProposta } from '@/types/propostas'

// Props
interface Props {
  propostas: Proposta[]
  isLoading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  isLoading: false
})

// Events
const emit = defineEmits<{
  view: [proposta: Proposta]
  edit: [proposta: Proposta]
  delete: [proposta: Proposta]
  generatePdf: [proposta: Proposta]
  convertToOrder: [proposta: Proposta]
  closeProposta: [proposta: Proposta]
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

const getEstadoBadge = (estado: EstadoProposta) => {
  switch (estado) {
    case EstadoProposta.RASCUNHO:
      return { variant: 'secondary' as const, text: 'Rascunho' }
    case EstadoProposta.FECHADO:
      return { variant: 'default' as const, text: 'Fechado' }
    default:
      return { variant: 'outline' as const, text: estado }
  }
}

const isValidDate = (date: string | Date | undefined) => {
  if (!date) return false
  const dateObj = typeof date === 'string' ? new Date(date) : date
  return !isNaN(dateObj.getTime())
}

const getValidadeBadge = (validade: string | Date | undefined) => {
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
const handleEdit = (proposta: Proposta) => {
  console.log('✏️ Editar proposta:', proposta.numero)
  emit('edit', proposta)
}

const handleDelete = (proposta: Proposta) => {
  if (confirm(`Tem certeza que deseja excluir a proposta ${proposta.numero}?`)) {
    console.log('🗑️ Excluir proposta:', proposta.numero)
    emit('delete', proposta)
  }
}

const handleGeneratePdf = (proposta: Proposta) => {
  console.log('📄 Gerar PDF da proposta:', proposta.numero)
  emit('generatePdf', proposta)
}

const handleConvertToOrder = (proposta: Proposta) => {
  if (confirm(`Converter a proposta ${proposta.numero} em encomenda?`)) {
    console.log('🛒 Converter para encomenda:', proposta.numero)
    emit('convertToOrder', proposta)
  }
}

const handleCloseProposta = (proposta: Proposta) => {
  if (confirm(`Fechar a proposta ${proposta.numero}? Esta ação não pode ser desfeita.`)) {
    console.log('✅ Fechar proposta:', proposta.numero)
    emit('closeProposta', proposta)
  }
}

// Helper functions
const isPropostaConvertida = (proposta: Proposta): boolean => {
  return proposta.encomenda !== null && proposta.encomenda !== undefined
}

const getEncomendaInfo = (proposta: Proposta) => {
  if (proposta.encomenda) {
    return {
      numero: proposta.encomenda.numero,
      id: proposta.encomenda.id
    }
  }
  return null
}

// Computed
const sortedPropostas = computed(() => {
  return [...props.propostas].sort((a, b) => {
    // Ordenar por número de proposta (mais recente primeira)
    return b.numero.localeCompare(a.numero, undefined, { numeric: true })
  })
})
</script>

<template>
  <div class="space-y-4">
    <!-- Loading skeleton -->
    <div v-if="isLoading" class="space-y-2">
      <div v-for="i in 5" :key="i" class="h-16 bg-muted rounded-md animate-pulse" />
    </div>

    <!-- Tabela -->
    <div v-else class="rounded-md border">
      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Número</TableHead>
            <TableHead>Cliente</TableHead>
            <TableHead>Data</TableHead>
            <TableHead>Validade</TableHead>
            <TableHead class="text-right">Valor</TableHead>
            <TableHead>Estado</TableHead>
            <TableHead class="w-[200px]">Ações</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-if="sortedPropostas.length === 0">
            <TableCell :colspan="7" class="h-24 text-center text-muted-foreground">
              Nenhuma proposta encontrada.
            </TableCell>
          </TableRow>
          
          <TableRow 
            v-for="proposta in sortedPropostas" 
            :key="proposta.id"
            class="hover:bg-muted/50"
          >
            <!-- Número -->
            <TableCell class="font-medium">
              {{ proposta.numero }}
            </TableCell>

            <!-- Cliente -->
            <TableCell>
              <div class="font-medium">{{ proposta.cliente?.nome || 'Cliente não encontrado' }}</div>
              <div v-if="proposta.cliente?.email" class="text-sm text-muted-foreground">
                {{ proposta.cliente.email }}
              </div>
            </TableCell>

            <!-- Data da Proposta -->
            <TableCell>
              {{ formatDate(proposta.data_proposta) }}
            </TableCell>

            <!-- Validade -->
            <TableCell>
              <Badge :variant="getValidadeBadge(proposta.validade).variant">
                {{ getValidadeBadge(proposta.validade).text }}
              </Badge>
            </TableCell>

            <!-- Valor Total -->
            <TableCell class="text-right font-medium">
              {{ formatCurrency(proposta.valor_total) }}
            </TableCell>

            <!-- Estado -->
            <TableCell>
              <Badge :variant="getEstadoBadge(proposta.estado).variant">
                {{ getEstadoBadge(proposta.estado).text }}
              </Badge>
            </TableCell>

            <!-- Ações -->
            <TableCell @click.stop>
              <div class="flex gap-1">
                <Button 
                  v-if="proposta.estado === EstadoProposta.RASCUNHO"
                  @click="handleEdit(proposta)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Editar"
                >
                  <Edit class="h-4 w-4" />
                </Button>
                
                <Button 
                  @click="handleGeneratePdf(proposta)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Gerar PDF"
                >
                  <FileText class="h-4 w-4" />
                </Button>
                
                <Button 
                  v-if="proposta.estado === EstadoProposta.RASCUNHO"
                  @click="handleCloseProposta(proposta)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0 text-green-600 hover:text-green-700"
                  title="Fechar Proposta"
                >
                  <CheckCircle class="h-4 w-4" />
                </Button>
                
                <!-- Botão de conversão para encomenda -->
                <Button 
                  v-if="proposta.estado === EstadoProposta.FECHADO && !isPropostaConvertida(proposta)"
                  @click="handleConvertToOrder(proposta)" 
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0"
                  title="Converter para Encomenda"
                >
                  <ShoppingCart class="h-4 w-4" />
                </Button>
                
                <!-- Indicador de proposta já convertida -->
                <Button 
                  v-if="proposta.estado === EstadoProposta.FECHADO && isPropostaConvertida(proposta)"
                  variant="ghost" 
                  size="sm"
                  class="h-8 w-8 p-0 text-blue-600 hover:text-blue-700 cursor-default"
                  :title="`Convertida em: ${getEncomendaInfo(proposta)?.numero}`"
                  disabled
                >
                  <Check class="h-4 w-4" />
                </Button>
                
                <Button 
                  v-if="proposta.estado === EstadoProposta.RASCUNHO"
                  @click="handleDelete(proposta)" 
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
    <div v-if="!isLoading && sortedPropostas.length > 0" class="text-sm text-muted-foreground text-center">
      Mostrando {{ sortedPropostas.length }} proposta{{ sortedPropostas.length !== 1 ? 's' : '' }}
    </div>
  </div>
</template>