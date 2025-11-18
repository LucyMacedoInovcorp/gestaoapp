import axios from 'axios';

const BASE_URL = 'http://127.0.0.1:8000';

// Criar instância do axios para rotas Fortify (sem prefixo /api)
const fortifyAxios = axios.create({
  baseURL: BASE_URL,
  withCredentials: true,
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
  }
});

export interface TwoFactorQrCode {
  svg: string;
  secret: string;
}

export interface TwoFactorRecoveryCodes {
  recoveryCodes: string[];
}

export const twoFactorService = {
  /**
   * Obter cookie CSRF
   */
  async getCsrfCookie(): Promise<void> {
    await axios.get(`${BASE_URL}/sanctum/csrf-cookie`, {
      withCredentials: true,
    });
  },

  /**
   * Habilitar autenticação em 2 fatores
   */
  async enable(password: string): Promise<void> {
    await this.getCsrfCookie();
    await fortifyAxios.post('/user/two-factor-authentication', { password });
  },

  /**
   * Obter QR Code para configurar 2FA
   */
  async getQrCode(): Promise<TwoFactorQrCode> {
    const response = await fortifyAxios.get('/user/two-factor-qr-code');
    return response.data;
  },

  /**
   * Confirmar habilitação do 2FA com código
   */
  async confirm(code: string): Promise<void> {
    await this.getCsrfCookie();
    await fortifyAxios.post('/user/confirmed-two-factor-authentication', { code });
  },

  /**
   * Obter códigos de recuperação
   */
  async getRecoveryCodes(): Promise<string[]> {
    const response = await fortifyAxios.get('/user/two-factor-recovery-codes');
    return response.data;
  },

  /**
   * Regenerar códigos de recuperação
   */
  async regenerateRecoveryCodes(): Promise<string[]> {
    await this.getCsrfCookie();
    const response = await fortifyAxios.post('/user/two-factor-recovery-codes');
    return response.data;
  },

  /**
   * Desabilitar autenticação em 2 fatores
   */
  async disable(password: string): Promise<void> {
    await this.getCsrfCookie();
    await fortifyAxios.delete('/user/two-factor-authentication', {
      data: { password }
    });
  },

  /**
   * Verificar se o usuário tem 2FA habilitado
   */
  async checkStatus(): Promise<boolean> {
    try {
      const response = await fortifyAxios.get('/api/user');
      return !!response.data.two_factor_confirmed_at;
    } catch (error) {
      return false;
    }
  }
};
