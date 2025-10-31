<script setup lang="ts">
import { ref } from 'vue'
import { 
  Users, Truck, Phone, FileText, Calendar, ShoppingCart, 
  ClipboardList, Building2, Banknote, CreditCard, 
  Receipt, Archive, Shield, UserCheck, Settings, 
  Globe, Contact, Clock, Zap, Package, Calculator, 
  FileCheck, ChevronRight, ChevronDown, Building
} from "lucide-vue-next"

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

// Estados dos submenus
const financeiroOpen = ref(false)
const gestaoAcessosOpen = ref(false)
const configuracoesOpen = ref(false)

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
    title: "Encomendas - Clientes",
    url: "/encomendas-clientes",
    icon: ShoppingCart,
  },
  {
    title: "Encomendas - Fornecedores",
    url: "/encomendas-fornecedores",
    icon: ClipboardList,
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
    title: "Faturas Fornecedores",
    url: "/financeiro/faturas-fornecedores",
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
]

// Submenu Configurações
const configuracoesItems = [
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

// Item Empresa
const empresaItem = {
  title: "Empresa",
  url: "/empresa",
  icon: Building,
}
</script>

<template>
  <SidebarProvider>
    <Sidebar>
      <SidebarContent>
      <!-- Menus Principais -->
      <SidebarGroup>
        <SidebarGroupLabel>Menus</SidebarGroupLabel>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem v-for="item in menuItems" :key="item.title">
              <SidebarMenuButton asChild>
                <a :href="item.url">
                  <component :is="item.icon" />
                  <span>{{ item.title }}</span>
                </a>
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
                    <a :href="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </a>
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
                    <a :href="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </a>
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
                    <a :href="subItem.url">
                      <component :is="subItem.icon" />
                      <span>{{ subItem.title }}</span>
                    </a>
                  </SidebarMenuSubButton>
                </SidebarMenuSubItem>
              </SidebarMenuSub>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>
      
      <!-- Empresa -->
      <SidebarGroup>
        <SidebarGroupContent>
          <SidebarMenu>
            <SidebarMenuItem>
              <SidebarMenuButton asChild>
                <a :href="empresaItem.url">
                  <component :is="empresaItem.icon" />
                  <span>{{ empresaItem.title }}</span>
                </a>
              </SidebarMenuButton>
            </SidebarMenuItem>
          </SidebarMenu>
        </SidebarGroupContent>
      </SidebarGroup>
    </SidebarContent>
  </Sidebar>
  <SidebarInset>
    <header class="flex h-16 shrink-0 items-center gap-2">
      <div class="flex items-center gap-2 px-4">
        <SidebarTrigger class="-ml-1" />
        <h1 class="text-lg font-semibold">Sistema de Gestão</h1>
      </div>
    </header>
    <div class="flex flex-1 flex-col gap-4 p-4 pt-0">
      <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <div class="aspect-video rounded-xl bg-muted/50 p-4">
          <h2 class="text-lg font-medium">Bem-vindo</h2>
          <p class="text-sm text-muted-foreground">Selecione uma opção no menu lateral.</p>
        </div>
      </div>
    </div>
  </SidebarInset>
  </SidebarProvider>
</template>

<style scoped>

</style>