import axios from 'axios'

export interface LoginCredentials {
  email: string
  password: string
  remember?: boolean
}

export interface User {
  id: number
  name: string
  email: string
  email_verified_at: string | null
  estado: string
  two_factor_enabled?: boolean
  created_at: string
  updated_at: string
}

export interface AuthResponse {
  user: User
  message?: string
}

class AuthService {
  /**
   * Obter o cookie CSRF (necessário para autenticação)
   */
  async getCsrfCookie(): Promise<void> {
    await axios.get('http://127.0.0.1:8000/sanctum/csrf-cookie', {
      withCredentials: true,
    })
  }

  /**
   * Fazer login
   */
  async login(credentials: LoginCredentials): Promise<User | { two_factor: boolean }> {
    // Obter cookie CSRF primeiro
    console.log('1. Obtendo CSRF cookie...')
    await this.getCsrfCookie()
    
    console.log('2. Enviando credenciais de login...')
    // Fazer login
    const response = await axios.post('http://127.0.0.1:8000/login', credentials, {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      }
    })

    // Verificar se precisa de 2FA
    if (response.data?.two_factor === true || response.status === 204) {
      // Fortify retorna 204 quando 2FA é necessário
      return { two_factor: true }
    }

    console.log('3. Login bem-sucedido, buscando dados do usuário...')
    // Retornar o usuário autenticado
    return this.getUser()
  }

  /**
   * Fazer logout
   */
  async logout(): Promise<void> {
    await axios.post('http://127.0.0.1:8000/logout', {}, {
      withCredentials: true,
    })
  }

  /**
   * Obter usuário autenticado
   */
  async getUser(): Promise<User> {
    console.log('4. Buscando dados do usuário autenticado...')
    const response = await axios.get('http://127.0.0.1:8000/api/user', {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
      }
    })
    console.log('5. Dados do usuário recebidos:', response.data)
    return response.data
  }

  /**
   * Verificar se o usuário está autenticado
   */
  async checkAuth(): Promise<boolean> {
    try {
      await this.getUser()
      return true
    } catch (error) {
      return false
    }
  }

  /**
   * Registrar novo usuário (se permitido)
   */
  async register(data: {
    name: string
    email: string
    password: string
    password_confirmation: string
  }): Promise<User> {
    await this.getCsrfCookie()

    await axios.post('http://127.0.0.1:8000/register', data, {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      }
    })

    return this.getUser()
  }

  /**
   * Solicitar recuperação de senha
   */
  async forgotPassword(email: string): Promise<{ message: string }> {
    await this.getCsrfCookie()

    const response = await axios.post('http://127.0.0.1:8000/forgot-password', { email }, {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      }
    })

    return response.data
  }

  /**
   * Redefinir senha
   */
  async resetPassword(data: {
    token: string
    email: string
    password: string
    password_confirmation: string
  }): Promise<{ message: string }> {
    await this.getCsrfCookie()

    const response = await axios.post('http://127.0.0.1:8000/reset-password', data, {
      withCredentials: true,
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      }
    })

    return response.data
  }
}

export default new AuthService()
