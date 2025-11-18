// services/api.ts
import axios from 'axios'
import router from '@/router'

const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api', // URL da API Laravel
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true, // Importante para cookies CSRF
})

// Interceptor para logging de requisições
api.interceptors.request.use(
  (config) => {
    console.log('API Request:', config.method?.toUpperCase(), config.url)
    return config
  }
)

// Interceptor para tratar erros
api.interceptors.response.use(
  (response) => {
    console.log('API Response:', response.status, response.config.url)
    return response
  },
  (error) => {
    console.error('API Error:', {
      status: error.response?.status,
      url: error.config?.url,
      message: error.message,
      data: error.response?.data
    })

    // Redirecionar para login se não autenticado
    if (error.response?.status === 401) {
      // Evitar loop de redirecionamento
      if (router.currentRoute.value.name !== 'Login') {
        router.push({ 
          name: 'Login',
          query: { redirect: router.currentRoute.value.fullPath }
        })
      }
    }

    // Exibir mensagem de erro ao usuário para erro 419 (CSRF token mismatch)
    if (error.response?.status === 419) {
      console.error('CSRF token inválido. Por favor, recarregue a página.')
    }

    return Promise.reject(error)
  }
)

export default api