import { defineStore } from 'pinia'
import { api } from 'src/api/clients/axios.client'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('auth_token') || null,
    isAuthenticated: !!localStorage.getItem('auth_token'),
    loading: false,
    error: null
  }),

  getters: {
    getUser: (state) => state.user,
    getToken: (state) => state.token,
    isLoading: (state) => state.loading,
    isAdmin: (state) => state.user?.role === 'admin',
    isEvaluador: (state) => state.user?.role === 'evaluador',
    isAEO: (state) => state.user?.role === 'aeo'
  },

  actions: {
    async login(credentials) {
      this.loading = true
      this.error = null
      try {
        const response = await api.post('/login', credentials)

        if (response.data.success) {
          const { token, user } = response.data

          localStorage.setItem('auth_token', token)
          localStorage.setItem('auth_user', JSON.stringify(user))

          this.token = token
          this.token = token
          this.user = user
          this.isAuthenticated = true

          return { success: true, user }
        } else {
          throw new Error(response.data.message || 'Error en autenticación')
        }
      } catch (error) {
        console.error('Error en login:', error)

        // 🔧 MEJORA: Manejo específico de errores
        if (error.response) {
          // Error del servidor (500, 401, etc.)
          const status = error.response.status
          const data = error.response.data

          switch (status) {
            case 500:
              this.error = 'Error interno del servidor. Por favor, intente más tarde.'
              break
            case 401:
              this.error = 'Credenciales inválidas'
              // Solo limpia si es error de autenticación
              this.clearAuth()
              break
            case 404:
              this.error = 'Endpoint no encontrado'
              break
            default:
              this.error = data.message || error.message
          }
        } else if (error.request) {
          // Error de red (no hay respuesta)
          this.error = 'Error de conexión. Verifique su red.'
        } else {
          // Error en la configuración de la petición
          this.error = error.message
        }

        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        if (this.token) {
          await api.post('/logout')
        }
      } catch (error) {
        console.error('Error en logout:', error)
      } finally {
        this.clearAuth()
      }
    },

    // ✅ MÉTODO PARA LIMPIAR LA AUTENTICACIÓN
    clearAuth() {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('auth_user')
      this.token = null
      this.user = null
      this.isAuthenticated = false
      this.error = null
    },

    // 🔧 CORRECCIÓN: Nombre correcto del método
    initAuth() {
      const token = localStorage.getItem('auth_token')
      const userStr = localStorage.getItem('auth_user')

      if (token) {
        this.token = token
        this.isAuthenticated = true

        if (userStr) {
          try {
            this.user = JSON.parse(userStr)
          } catch (e) {
            console.error('Error parsing user:', e)
            this.clearAuth() // Limpia si el usuario es inválido
          }
        }
      } else {
        this.isAuthenticated = false
      }
    }
  }
})
