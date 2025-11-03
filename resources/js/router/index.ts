import { createRouter, createWebHistory } from 'vue-router'

// Importar componentes/páginas
import Dashboard from '@/pages/Dashboard.vue'
import ClientesPage from '@/pages/ClientesPage.vue'
import FornecedoresPage from '@/pages/FornecedoresPage.vue'

const routes = [
  {
    path: '/',
    name: 'Dashboard',
    component: Dashboard
  },
  {
    path: '/clientes',
    name: 'Clientes',
    component: ClientesPage
  },
  {
    path: '/fornecedores',
    name: 'Fornecedores',
    component: FornecedoresPage
  },
  {
    path: '/contactos',
    name: 'Contactos',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/propostas',
    name: 'Propostas',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/calendario',
    name: 'Calendario',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/encomendas-clientes',
    name: 'EncomendasClientes',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/encomendas-fornecedores',
    name: 'EncomendasFornecedores',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/ordens-trabalho',
    name: 'OrdensTrabalho',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/arquivo-digital',
    name: 'ArquivoDigital',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/empresa',
    name: 'Empresa',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  // Financeiro
  {
    path: '/financeiro/contas-bancarias',
    name: 'ContasBancarias',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/financeiro/conta-corrente-clientes',
    name: 'ContaCorrenteClientes',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/financeiro/faturas-fornecedores',
    name: 'FaturasFornecedores',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  // Gestão de Acessos
  {
    path: '/gestao-acessos/utilizadores',
    name: 'Utilizadores',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/gestao-acessos/permissoes',
    name: 'Permissoes',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  // Configurações
  {
    path: '/configuracoes/entidades-paises',
    name: 'EntidadesPaises',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/contactos-funcoes',
    name: 'ContactosFuncoes',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/calendario-tipos',
    name: 'CalendarioTipos',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/calendario-accoes',
    name: 'CalendarioAccoes',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/artigos',
    name: 'Artigos',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/financeiro-iva',
    name: 'FinanceiroIva',
    component: () => import('@/pages/PlaceholderPage.vue')
  },
  {
    path: '/configuracoes/logs',
    name: 'Logs',
    component: () => import('@/pages/PlaceholderPage.vue')
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router