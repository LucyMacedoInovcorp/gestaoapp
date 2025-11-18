import { defineStore } from 'pinia'
import { ref } from 'vue'
import AuthService, { type User, type LoginCredentials } from '@/services/auth'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const isAuthenticated = ref(false)
  const loading = ref(false)

  /**
   * Fazer login
   */
  async function login(credentials: LoginCredentials) {
    loading.value = true
    try {
      const result = await AuthService.login(credentials)
      
      // Verificar se precisa de 2FA
      if ('two_factor' in result && result.two_factor) {
        return { two_factor: true }
      }
      
      user.value = result as User
      isAuthenticated.value = true
      return result
    } finally {
      loading.value = false
    }
  }

  /**
   * Fazer logout
   */
  async function logout() {
    loading.value = true
    try {
      await AuthService.logout()
      user.value = null
      isAuthenticated.value = false
    } finally {
      loading.value = false
    }
  }

  /**
   * Carregar usuário autenticado
   */
  async function fetchUser() {
    loading.value = true
    try {
      const userData = await AuthService.getUser()
      user.value = userData
      isAuthenticated.value = true
      return userData
    } catch (error) {
      user.value = null
      isAuthenticated.value = false
      throw error
    } finally {
      loading.value = false
    }
  }

  /**
   * Verificar autenticação
   */
  async function checkAuth() {
    loading.value = true
    try {
      const authenticated = await AuthService.checkAuth()
      isAuthenticated.value = authenticated
      
      if (authenticated && !user.value) {
        await fetchUser()
      }
      
      return authenticated
    } catch (error) {
      isAuthenticated.value = false
      user.value = null
      return false
    } finally {
      loading.value = false
    }
  }

  /**
   * Registrar novo usuário
   */
  async function register(data: {
    name: string
    email: string
    password: string
    password_confirmation: string
  }) {
    loading.value = true
    try {
      const userData = await AuthService.register(data)
      user.value = userData
      isAuthenticated.value = true
      return userData
    } finally {
      loading.value = false
    }
  }

  return {
    user,
    isAuthenticated,
    loading,
    login,
    logout,
    fetchUser,
    checkAuth,
    register,
  }
})
