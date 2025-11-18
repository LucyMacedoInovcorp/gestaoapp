<template>
  <Card class="p-4">
    <div class="flex items-center gap-4 mb-4">
      <Search class="w-5 h-5 text-gray-500" />
      <h3 class="text-lg font-medium">Filtros</h3>
      <Button 
        v-if="temFiltrosAplicados" 
        variant="outline" 
        size="sm" 
        @click="limpar"
        class="ml-auto"
      >
        Limpar Filtros
      </Button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
      <!-- Pesquisa -->
      <div class="space-y-2">
        <Label for="search">Pesquisar</Label>
        <Input
          id="search"
          v-model="filtrosLocal.search"
          placeholder="Número da fatura ou fornecedor..."
          class="w-full"
        />
      </div>

      <!-- Estado -->
      <div class="space-y-2">
        <Label for="estado">Estado</Label>
        <Select v-model="filtrosLocal.estado">
          <SelectTrigger>
            <SelectValue placeholder="Todos os estados" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="todos">Todos os estados</SelectItem>
            <SelectItem value="pendente_pagamento">Pendente Pagamento</SelectItem>
            <SelectItem value="paga">Paga</SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Fornecedor -->
      <div class="space-y-2">
        <Label for="fornecedor">Fornecedor</Label>
        <Select v-model="filtrosLocal.fornecedor_id">
          <SelectTrigger>
            <SelectValue placeholder="Todos os fornecedores" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="">Todos os fornecedores</SelectItem>
            <SelectItem 
              v-for="fornecedor in fornecedores" 
              :key="fornecedor.id"
              :value="fornecedor.id.toString()"
            >
              {{ fornecedor.nome }}
            </SelectItem>
          </SelectContent>
        </Select>
      </div>

      <!-- Data de Vencimento - Início -->
      <div class="space-y-2">
        <Label for="vencimento_inicio">Vencimento Início</Label>
        <Input
          id="vencimento_inicio"
          v-model="filtrosLocal.vencimento_inicio"
          type="date"
          class="w-full"
        />
      </div>

      <!-- Data de Vencimento - Fim -->
      <div class="space-y-2">
        <Label for="vencimento_fim">Vencimento Fim</Label>
        <Input
          id="vencimento_fim"
          v-model="filtrosLocal.vencimento_fim"
          type="date"
          class="w-full"
        />
      </div>
    </div>

    <!-- Botões de Ação -->
    <div class="flex justify-end gap-2 mt-4">
      <Button variant="outline" @click="limpar">
        Limpar
      </Button>
      <Button @click="aplicar">
        Aplicar Filtros
      </Button>
    </div>

    <!-- Tags de Filtros Aplicados -->
    <div v-if="temFiltrosAplicados" class="flex flex-wrap gap-2 mt-4">
      <Badge v-if="filtros.search" variant="secondary" class="flex items-center gap-1">
        Pesquisa: {{ filtros.search }}
        <X class="w-3 h-3 cursor-pointer" @click="removerFiltro('search')" />
      </Badge>
      
      <Badge v-if="filtros.estado" variant="secondary" class="flex items-center gap-1">
        Estado: {{ estadoLabel(filtros.estado) }}
        <X class="w-3 h-3 cursor-pointer" @click="removerFiltro('estado')" />
      </Badge>
      
      <Badge v-if="filtros.fornecedor_id" variant="secondary" class="flex items-center gap-1">
        Fornecedor: {{ fornecedorSelecionado?.nome }}
        <X class="w-3 h-3 cursor-pointer" @click="removerFiltro('fornecedor_id')" />
      </Badge>
      
      <Badge v-if="filtros.vencimento_inicio" variant="secondary" class="flex items-center gap-1">
        De: {{ formatarData(filtros.vencimento_inicio) }}
        <X class="w-3 h-3 cursor-pointer" @click="removerFiltro('vencimento_inicio')" />
      </Badge>
      
      <Badge v-if="filtros.vencimento_fim" variant="secondary" class="flex items-center gap-1">
        Até: {{ formatarData(filtros.vencimento_fim) }}
        <X class="w-3 h-3 cursor-pointer" @click="removerFiltro('vencimento_fim')" />
      </Badge>
    </div>
  </Card>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { Card } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Badge } from '@/components/ui/badge';
import { Search, X } from 'lucide-vue-next';
import type { FaturaFornecedorFiltros, FornecedorSelect } from '@/types/faturaFornecedor';

interface Props {
  filtros: FaturaFornecedorFiltros;
  fornecedores: FornecedorSelect[];
}

interface Emits {
  (e: 'aplicar-filtros', filtros: FaturaFornecedorFiltros): void;
  (e: 'limpar-filtros'): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

// Estado local dos filtros
const filtrosLocal = ref<FaturaFornecedorFiltros>({ ...props.filtros });

// Computed
const temFiltrosAplicados = computed(() => {
  return !!(
    props.filtros.search ||
    props.filtros.estado ||
    props.filtros.fornecedor_id ||
    props.filtros.vencimento_inicio ||
    props.filtros.vencimento_fim
  );
});

const fornecedorSelecionado = computed(() => {
  return props.fornecedores.find(f => f.id === props.filtros.fornecedor_id);
});

// Watchers
watch(() => props.filtros, (novosFiltros) => {
  filtrosLocal.value = { ...novosFiltros };
}, { deep: true });

// Funções
const aplicar = () => {
  emit('aplicar-filtros', { ...filtrosLocal.value });
};

const limpar = () => {
  filtrosLocal.value = {
    search: '',
    estado: undefined,
    fornecedor_id: undefined,
    vencimento_inicio: '',
    vencimento_fim: '',
  };
  emit('limpar-filtros');
};

const removerFiltro = (campo: keyof FaturaFornecedorFiltros) => {
  const novosFiltros = { ...props.filtros };
  if (campo === 'fornecedor_id') {
    novosFiltros[campo] = undefined;
  } else if (campo === 'estado') {
    novosFiltros[campo] = undefined;
  } else {
    novosFiltros[campo] = '';
  }
  emit('aplicar-filtros', novosFiltros);
};

const estadoLabel = (estado: string): string => {
  const labels = {
    'pendente_pagamento': 'Pendente Pagamento',
    'paga': 'Paga'
  };
  return labels[estado as keyof typeof labels] || estado;
};

const formatarData = (data: string): string => {
  return new Date(data + 'T00:00:00').toLocaleDateString('pt-PT');
};

// Aplicar filtros automaticamente quando houver mudanças (com debounce)
let timeoutId: ReturnType<typeof setTimeout>;
watch(filtrosLocal, () => {
  clearTimeout(timeoutId);
  timeoutId = setTimeout(() => {
    aplicar();
  }, 500);
}, { deep: true });

onMounted(() => {
  filtrosLocal.value = { ...props.filtros };
});
</script>