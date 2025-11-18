<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { EntidadesService } from '@/data/entidades'
import { ContactosService } from '@/data/contactos'
import { empresaService } from '@/services/empresaService'
import { TipoEntidade, type Entidade } from '@/types/entidades'
import type { EmpresaResponse } from '@/types/empresa'

const entidades = ref<Entidade[]>([])
const empresa = ref<EmpresaResponse | null>(null)
const loading = ref(true)

const totalClientes = ref(0)
const totalFornecedores = ref(0)
const totalEntidades = ref(0)
const totalContactos = ref(0)

onMounted(async () => {
  try {
    const [entidadesData, contactos, empresaData] = await Promise.all([
      EntidadesService.getAll(),
      ContactosService.getAll(),
      empresaService.getEmpresa()
    ])
    
    entidades.value = entidadesData
    empresa.value = empresaData
    
    totalEntidades.value = entidades.value.length
    totalClientes.value = entidades.value.filter(e => e.tipo.includes(TipoEntidade.CLIENTE)).length
    totalFornecedores.value = entidades.value.filter(e => e.tipo.includes(TipoEntidade.FORNECEDOR)).length
    totalContactos.value = contactos.length
    
  } catch (error) {
    console.error('Erro ao carregar dados:', error)
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="space-y-6">
    <!-- Cabeçalho com Logo -->
    <div class="flex flex-col items-center space-y-4">
      <div class="flex justify-center">
        <img 
          :src="empresa?.logotipo_url || '/assets/images/techhardware-pro-logo-hd.svg'" 
          :alt="empresa?.nome || 'TechHardware Pro'" 
          class="h-32 w-auto drop-shadow-lg hover:scale-105 transition-transform duration-300"
        />
      </div>
      <p class="text-muted-foreground text-center max-w-2xl">
        Bem-vindo ao TechHardware Pro. Aqui encontra um resumo da sua atividade de vendas de hardware tecnológico.
      </p>
    </div>

    <!-- Estatísticas -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
      <div class="rounded-lg border p-6">
        <div class="flex items-center space-x-2">
          <div class="space-y-2">
            <p class="text-sm font-medium text-muted-foreground">Total Entidades</p>
            <p class="text-2xl font-bold">{{ loading ? '-' : totalEntidades }}</p>
          </div>
        </div>
      </div>
      
      <div class="rounded-lg border p-6">
        <div class="flex items-center space-x-2">
          <div class="space-y-2">
            <p class="text-sm font-medium text-muted-foreground">Clientes</p>
            <p class="text-2xl font-bold">{{ loading ? '-' : totalClientes }}</p>
          </div>
        </div>
      </div>
      
      <div class="rounded-lg border p-6">
        <div class="flex items-center space-x-2">
          <div class="space-y-2">
            <p class="text-sm font-medium text-muted-foreground">Fornecedores</p>
            <p class="text-2xl font-bold">{{ loading ? '-' : totalFornecedores }}</p>
          </div>
        </div>
      </div>
      
      <div class="rounded-lg border p-6">
        <div class="flex items-center space-x-2">
          <div class="space-y-2">
            <p class="text-sm font-medium text-muted-foreground">Contactos</p>
            <p class="text-2xl font-bold">{{ loading ? '-' : totalContactos }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Ações Rápidas -->
    <div class="space-y-4">
      <h2 class="text-xl font-semibold">Ações Rápidas</h2>
      <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <router-link
          to="/clientes"
          class="flex flex-col items-center justify-center rounded-lg border p-6 text-center hover:bg-accent transition-colors"
        >
          <div class="mb-2 text-2xl">👥</div>
          <h3 class="font-medium">Gerir Clientes</h3>
          <p class="text-sm text-muted-foreground">Ver e gerir clientes</p>
        </router-link>
        
        <router-link
          to="/fornecedores"
          class="flex flex-col items-center justify-center rounded-lg border p-6 text-center hover:bg-accent transition-colors"
        >
          <div class="mb-2 text-2xl">🚚</div>
          <h3 class="font-medium">Gerir Fornecedores</h3>
          <p class="text-sm text-muted-foreground">Ver e gerir fornecedores</p>
        </router-link>
        
        <router-link
          to="/contactos"
          class="flex flex-col items-center justify-center rounded-lg border p-6 text-center hover:bg-accent transition-colors"
        >
          <div class="mb-2 text-2xl">📞</div>
          <h3 class="font-medium">Gerir Contactos</h3>
          <p class="text-sm text-muted-foreground">Ver e gerir contactos</p>
        </router-link>
        
        <router-link
          to="/propostas"
          class="flex flex-col items-center justify-center rounded-lg border p-6 text-center hover:bg-accent transition-colors"
        >
          <div class="mb-2 text-2xl">📄</div>
          <h3 class="font-medium">Propostas</h3>
          <p class="text-sm text-muted-foreground">Criar e gerir propostas</p>
        </router-link>
        
        <router-link
          to="/calendario"
          class="flex flex-col items-center justify-center rounded-lg border p-6 text-center hover:bg-accent transition-colors"
        >
          <div class="mb-2 text-2xl">📅</div>
          <h3 class="font-medium">Calendário</h3>
          <p class="text-sm text-muted-foreground">Ver agenda e eventos</p>
        </router-link>
      </div>
    </div>

    <!-- Atividade Recente -->
    <div class="space-y-4">
      <h2 class="text-xl font-semibold">Atividade Recente</h2>
      <div class="rounded-lg border p-6">
        <div class="space-y-4">
          <div class="flex items-start space-x-3">
            <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
            <div class="flex-1 space-y-1">
              <p class="text-sm font-medium">Nova entidade criada</p>
              <p class="text-xs text-muted-foreground">Há 2 horas</p>
            </div>
          </div>
          
          <div class="flex items-start space-x-3">
            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
            <div class="flex-1 space-y-1">
              <p class="text-sm font-medium">Proposta enviada</p>
              <p class="text-xs text-muted-foreground">Há 4 horas</p>
            </div>
          </div>
          
          <div class="flex items-start space-x-3">
            <div class="w-2 h-2 bg-orange-500 rounded-full mt-2"></div>
            <div class="flex-1 space-y-1">
              <p class="text-sm font-medium">Reunião agendada</p>
              <p class="text-xs text-muted-foreground">Há 1 dia</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>