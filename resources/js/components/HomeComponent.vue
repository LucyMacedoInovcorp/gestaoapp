<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { 
  Users, Truck, Phone, FileText, Calendar, ShoppingCart, 
  Building2, Banknote, CreditCard, 
  Receipt, Archive, Shield, UserCheck, Settings, 
  Globe, Contact, Clock, Zap, Package, Calculator, 
  FileCheck, ChevronRight, ChevronDown, Building, LogOut, User, ShieldCheck
} from "lucide-vue-next"
import { empresaService } from '@/services/empresaService'
import type { EmpresaResponse } from '@/types/empresa'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { Button } from '@/components/ui/button'

import {
  Sidebar,
  SidebarContent,
  SidebarGroup,
  SidebarGroupContent,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuButton,
  SidebarMenuItem,
  SidebarMenuSub,
  SidebarMenuSubItem,
  SidebarMenuSubButton,
  SidebarProvider,
  SidebarInset,
  SidebarTrigger,
} from "@/components/ui/sidebar"

const router = useRouter()
const authStore = useAuthStore()

// Estados dos submenus
const financeiroOpen = ref(false)
const gestaoAcessosOpen = ref(false)
const configuracoesOpen = ref(false)

// Dados da empresa
const empresa = ref<EmpresaResponse | null>(null)

/**
 * Carregar dados da empresa
 */
const carregarEmpresa = async () => {
  try {
    empresa.value = await empresaService.getEmpresa()
  } catch (error) {
    console.error('Erro ao carregar dados da empresa:', error)
  }
}

/**
 * Listener para recarregar empresa quando logo for atualizado
 */
const handleLogoAtualizado = () => {
  carregarEmpresa()
}

// Adicionar listener quando componente for montado
if (typeof window !== 'undefined') {
  window.addEventListener('empresa-logo-atualizado', handleLogoAtualizado)
}

/**
 * Fazer logout
 */

// Adicionar listener para evento de logo atualizado
if (typeof window !== 'undefined') {
  window.addEventListener('empresa-logo-atualizado', handleLogoAtualizado)
}

/**
 * Fazer logout
 */
const handleLogout = async () => {
  try {
    await authStore.logout()
    router.push({ name: 'Login' })
  } catch (error) {
    console.error('Erro ao fazer logout:', error)
  }
}

// Carregar dados da empresa ao montar o componente
onMounted(() => {
  carregarEmpresa()
})

// Menu items principais
const menuItems = [
  {
    title: "Clientes",
    url: "/clientes",
    icon: Users,
  },
  {
    title: "Fornecedores",
    url: "/fornecedores",
    icon: Truck,
  },
  {
    title: "Contactos",
    url: "/contactos",
    icon: Phone,
  },
  {
    title: "Propostas",
    url: "/propostas",
    icon: FileText,
  },
  {
    title: "Calendário",
    url: "/calendario",
    icon: Calendar,
  },
  {
    title: "Encomendas",
    url: "/encomendas",
    icon: ShoppingCart,
  },
  {
    title: "Ordens de Trabalho",
    url: "/ordens-trabalho",
    icon: FileCheck,
  },
]

// Submenu Financeiro
const financeiroItems = [
  {
    title: "Contas Bancárias",
    url: "/financeiro/contas-bancarias",
    icon: CreditCard,
  },
  {
    title: "Conta Corrente Clientes",
    url: "/financeiro/conta-corrente-clientes",
    icon: Banknote,
  },
  {
    title: "Faturas Fornecedor",
    url: "/faturas-fornecedor",
    icon: Receipt,
  },
]

// Menu items secundários
const secondaryItems = [
  {
    title: "Arquivo Digital",
    url: "/arquivo-digital",
    icon: Archive,
  },
]

// Submenu Gestão de Acessos
const gestaoAcessosItems = [
  {
    title: "Utilizadores",
    url: "/gestao-acessos/utilizadores",
    icon: UserCheck,
  },
  {
    title: "Permissões",
    url: "/gestao-acessos/permissoes",
    icon: Shield,
  },
  {
    title: "Segurança (2FA)",
    url: "/gestao-acessos/seguranca",
    icon: ShieldCheck,
  },
]

// Submenu Configurações
const configuracoesItems = [
  {
    title: "Empresa",
    url: "/configuracoes/empresa",
    icon: Building,
  },
  {
    title: "Entidades - Países",
    url: "/configuracoes/entidades-paises",
    icon: Globe,
  },
  {
    title: "Contactos - Funções",
    url: "/configuracoes/contactos-funcoes",
    icon: Contact,
  },
  {
    title: "Calendário - Tipos",
    url: "/configuracoes/calendario-tipos",
    icon: Clock,
  },
  {
    title: "Calendário - Acções",
    url: "/configuracoes/calendario-accoes",
    icon: Zap,
  },
  {
    title: "Artigos",
    url: "/configuracoes/artigos",
    icon: Package,
  },
  {
    title: "Financeiro - IVA",
    url: "/configuracoes/financeiro-iva",
    icon: Calculator,
  },
  {
    title: "Logs",
    url: "/configuracoes/logs",
    icon: FileCheck,
  },
]


</script>

<template>
  <SidebarProvider>
    <Sidebar>
      <SidebarContent>
      <!-- Menus Principais -->
      <SidebarGroup>
        <SidebarGroupLabel>
          <router-link 
            to="/" 
            class="cursor-pointer hover:text-primary transition-colors duration-200 flex items-center gap-2"
            title="Voltar ao Dashboard"
          >
            🏠 TechHardware Pro
          </router-link>
        </SidebarGroupLabel>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem v-for="item in menuItems" :key="item.title">
              <SidebarMenuButton asChild>
                <router-link :to="item.url">
                  <component :is="item.icon" />
                  <span>{{ item.title }}</span>
                </router-link>
              </SidebarMenuButton>
            </SidebarMenuItem>
            
            <!-- Financeiro com submenu -->
            <SidebarMenuItem>
              <SidebarMenuButton @click="financeiroOpen = !financeiroOpen">
                <Building2 />
                <span>Financeiro</span>
                <ChevronDown v-if="financeiroOpen" class="ml-auto transition-transform duration-200" />
                <ChevronRight v-else class="ml-auto transition-transform duration-200" />
              </SidebarMenuButton>
              <SidebarMenuSub v-if="financeiroOpen">
                <SidebarMenuSubItem v-for="subItem in financeiroItems" :key="subItem.title">
                  <SidebarMenuSubButton asChild>
                    <router-link :to="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </router-link>
                  </SidebarMenuSubButton>
                </SidebarMenuSubItem>
              </SidebarMenuSub>
            </SidebarMenuItem>
            
            <!-- Arquivo Digital -->
            <SidebarMenuItem v-for="item in secondaryItems" :key="item.title">
              <SidebarMenuButton asChild>
                <a :href="item.url">
                  <component :is="item.icon" />
                  <span>{{ item.title }}</span>
                </a>
              </SidebarMenuButton>
            </SidebarMenuItem>
            
            <!-- Gestão de Acessos com submenu -->
            <SidebarMenuItem>
              <SidebarMenuButton @click="gestaoAcessosOpen = !gestaoAcessosOpen">
                <Shield />
                <span>Gestão de Acessos</span>
                <ChevronDown v-if="gestaoAcessosOpen" class="ml-auto transition-transform duration-200" />
                <ChevronRight v-else class="ml-auto transition-transform duration-200" />
              </SidebarMenuButton>
              <SidebarMenuSub v-if="gestaoAcessosOpen">
                <SidebarMenuSubItem v-for="subItem in gestaoAcessosItems" :key="subItem.title">
                  <SidebarMenuSubButton asChild>
                    <router-link :to="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </router-link>
                  </SidebarMenuSubButton>
                </SidebarMenuSubItem>
              </SidebarMenuSub>
            </SidebarMenuItem>
            
            <!-- Configurações com submenu -->
            <SidebarMenuItem>
              <SidebarMenuButton @click="configuracoesOpen = !configuracoesOpen">
                <Settings />
                <span>Configurações</span>
                <ChevronDown v-if="configuracoesOpen" class="ml-auto transition-transform duration-200" />
                <ChevronRight v-else class="ml-auto transition-transform duration-200" />
              </SidebarMenuButton>
              <SidebarMenuSub v-if="configuracoesOpen">
                <SidebarMenuSubItem v-for="subItem in configuracoesItems" :key="subItem.title">
                  <SidebarMenuSubButton asChild>
                    <router-link :to="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </router-link>
                  </SidebarMenuSubButton>
                </SidebarMenuSubItem>
              </SidebarMenuSub>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>
      

    </SidebarContent>
  </Sidebar>
  <SidebarInset>
    <header class="flex h-16 shrink-0 items-center gap-2 justify-between px-4">
      <div class="flex items-center gap-2">
        <SidebarTrigger class="-ml-1" />
        
        <!-- Logotipo da Empresa -->
        <div v-if="empresa?.logotipo_url" class="flex items-center gap-2">
          <img 
            :src="empresa.logotipo_url" 
            :alt="empresa.nome"
            class="h-8 w-auto object-contain"
          />
        </div>
        
        <!-- Nome da empresa ou título padrão -->
        <h1 class="text-lg font-semibold">
          {{ empresa?.nome || 'TechHardware Pro' }}
        </h1>
      </div>

      <!-- Menu de usuário -->
      <DropdownMenu>
        <DropdownMenuTrigger as-child>
          <Button variant="ghost" size="icon" class="rounded-full">
            <User class="h-5 w-5" />
          </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end" class="w-56">
          <DropdownMenuLabel>
            <div class="flex flex-col space-y-1">
              <p class="text-sm font-medium">{{ authStore.user?.name }}</p>
              <p class="text-xs text-muted-foreground">{{ authStore.user?.email }}</p>
            </div>
          </DropdownMenuLabel>
          <DropdownMenuSeparator />
          <DropdownMenuItem @click="handleLogout" class="cursor-pointer">
            <LogOut class="mr-2 h-4 w-4" />
            <span>Sair</span>
          </DropdownMenuItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </header>
    <div class="flex-1 flex flex-col gap-4 p-4 pt-0">
      <router-view />
    </div>
  </SidebarInset>
  </SidebarProvider>
</template>

<style scoped>

</style>