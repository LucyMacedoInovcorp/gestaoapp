import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

// Importar componentes/páginas
import Dashboard from '@/pages/Dashboard.vue'
import ClientesPage from '@/pages/ClientesPage.vue'
import FornecedoresPage from '@/pages/FornecedoresPage.vue'
import ArtigosPage from '@/pages/ArtigosPage.vue'
import PropostasPage from '@/pages/PropostasPage.vue'
import LoginPage from '@/pages/LoginPage.vue'
import RegisterPage from '@/pages/RegisterPage.vue'
// import EncomendasPage from '@/pages/EncomendasPage.vue'

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: LoginPage,
    meta: { requiresGuest: true }
  },
  {
    path: '/register',
    name: 'Register',
    component: RegisterPage,
    meta: { requiresGuest: true }
  },
  {
    path: '/two-factor-challenge',
    name: 'TwoFactorChallenge',
    component: () => import('@/pages/TwoFactorChallengePage.vue'),
    meta: { requiresGuest: true }
  },
  {
    path: '/',
    name: 'Dashboard',
    component: Dashboard,
    meta: { requiresAuth: true }
  },
  {
    path: '/clientes',
    name: 'Clientes',
    component: ClientesPage,
    meta: { requiresAuth: true }
  },
  {
    path: '/fornecedores',
    name: 'Fornecedores',
    component: FornecedoresPage,
    meta: { requiresAuth: true }
  },
  {
    path: '/contactos',
    name: 'Contactos',
    component: () => import('@/pages/ContactosPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/propostas',
    name: 'Propostas',
    component: PropostasPage,
    meta: { requiresAuth: true }
  },
  {
    path: '/calendario',
    name: 'Calendario',
    component: () => import('@/pages/CalendarioPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/encomendas',
    name: 'Encomendas',
    component: () => import('@/pages/EncomendasPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/ordens-trabalho',
    name: 'OrdensTrabalho',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/arquivo-digital',
    name: 'ArquivoDigital',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/empresa',
    name: 'Empresa',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  // Financeiro
  {
    path: '/financeiro/contas-bancarias',
    name: 'ContasBancarias',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/financeiro/conta-corrente-clientes',
    name: 'ContaCorrenteClientes',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/faturas-fornecedor',
    name: 'FaturasFornecedor',
    component: () => import('@/pages/FaturasFornecedorPage.vue'),
    meta: { requiresAuth: true }
  },
  // Gestão de Acessos
  {
    path: '/gestao-acessos/utilizadores',
    name: 'Utilizadores',
    component: () => import('@/pages/UtilizadoresPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/gestao-acessos/permissoes',
    name: 'Permissoes',
    component: () => import('@/pages/PermissoesPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/gestao-acessos/seguranca',
    name: 'Seguranca',
    component: () => import('@/pages/SecuritySettingsPage.vue'),
    meta: { requiresAuth: true }
  },
  // Configurações
  {
    path: '/configuracoes/entidades-paises',
    name: 'EntidadesPaises',
    component: () => import('@/pages/PaisesPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/contactos-funcoes',
    name: 'ContactosFuncoes',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/calendario-tipos',
    name: 'CalendarioTipos',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/calendario-accoes',
    name: 'CalendarioAccoes',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/artigos',
    name: 'ConfiguracoesArtigos',
    component: ArtigosPage,
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/financeiro-iva',
    name: 'FinanceiroIva',
    component: () => import('@/pages/PlaceholderPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/empresa',
    name: 'Empresa',
    component: () => import('@/pages/EmpresaPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/configuracoes/logs',
    name: 'Logs',
    component: () => import('@/pages/LogsPage.vue'),
    meta: { requiresAuth: true }
  },
  {
    path: '/test-select',
    name: 'TestSelect',
    component: () => import('@/components/TestSelect.vue'),
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

// Guard de navegação global
router.beforeEach(async (to, _from, next) => {
  const authStore = useAuthStore()
  
  // Verificar autenticação apenas se necessário
  if (!authStore.user && !to.meta.requiresGuest) {
    try {
      await authStore.checkAuth()
    } catch (error) {
      // Ignorar erro silenciosamente, o guard vai redirecionar se necessário
    }
  }

  // Rotas que requerem autenticação
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'Login', query: { redirect: to.fullPath } })
    return
  }

  // Rotas que requerem guest (não autenticado)
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next({ name: 'Dashboard' })
    return
  }

  next()
})

export default router