// src/utils/auth.js
import { api } from 'src/api/clients/axios.client'

export const auth = {
  // Guardar tokens
  setTokens: (tokens) => {
    if (tokens.access_token) {
      localStorage.setItem('auth_token', tokens.access_token)
    }
    if (tokens.refresh_token) {
      localStorage.setItem('refresh_token', tokens.refresh_token)
    }
  },

  // Obtener token
  getToken: () => {
    return localStorage.getItem('auth_token') ||
           localStorage.getItem('access_token')
  },

  // Verificar si está autenticado
  isAuthenticated: async () => {
    const token = auth.getToken()
    if (!token) return false

    try {
      // Verificar si el token está expirado (si es JWT)
      const payload = JSON.parse(atob(token.split('.')[1]))
      const isExpired = payload.exp < Date.now() / 1000

      if (isExpired) {
        // Intentar refrescar token
        return await auth.refreshToken()
      }

      return true
    } catch  {
      // Si no es JWT, hacemos una petición para validar el token
      // Pero solo si no estamos en una ruta pública
      try {
        await api.get('/auth/verify') // Endpoint para verificar token
        return true
      } catch {
        return false
      }
    }
  },

  // Refrescar token
  refreshToken: async () => {
    try {
      const refreshToken = localStorage.getItem('refresh_token')
      if (!refreshToken) return false

      const response = await api.post('/auth/refresh', {
        refresh_token: refreshToken
      })

      if (response.data.access_token) {
        auth.setTokens(response.data)
        return true
      }
      return false
    } catch {
      auth.clear()
      return false
    }
  },

  // Limpiar autenticación
  clear: () => {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('access_token')
    localStorage.removeItem('refresh_token')
    sessionStorage.removeItem('auth_token')

    // Redirigir a login
    if (!window.location.pathname.includes('/login')) {
      window.location.href = '/login'
    }
  }
}

export default auth
