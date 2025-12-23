// src/composables/useAuth.js
import { ref} from 'vue'
import { authService } from 'src/api/services/auth.service'

export function useAuth() {
  const user = ref(null)
  const loading = ref(false)
  const error = ref(null)

  const login = async (credentials) => {
    loading.value = true
    error.value = null

    try {
      // Convertir credenciales a objeto plano antes de enviar
      const plainCredentials = {
        email: String(credentials.email || ''),
        password: String(credentials.password || '')
      }

      console.log('Enviando login con:', plainCredentials) // Para depuración

      const response = await authService.login(plainCredentials)

      // Procesar respuesta
      let userData = null
      let token = null

      if (response.data) {
        // Manejar diferentes estructuras de respuesta
        const responseData = response.data

        if (responseData.data) {
          // Estructura: { data: { user: {...}, token: '...' } }
          userData = responseData.data.user || responseData.data
          token = responseData.data.token
        } else if (responseData.user) {
          // Estructura: { user: {...}, token: '...' }
          userData = responseData.user
          token = responseData.token
        } else {
          // Estructura simple
          userData = responseData
          token = responseData.token
        }

        // Guardar token
        if (token) {
          localStorage.setItem('token', token)
        }

        // Guardar usuario (solo datos esenciales)
        if (userData) {
          const plainUser = {
            id: userData.id || null,
            name: userData.name || '',
            email: userData.email || '',
            // Agrega otros campos necesarios
          }
          user.value = plainUser
          localStorage.setItem('user', JSON.stringify(plainUser))
        }
      }

      return user.value
    } catch (err) {
      console.error('Login error details:', err)
      user.value = null
      error.value = err.response?.data?.message || err.message || 'Error al iniciar sesión'
      throw err
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    try {
      await authService.logout()
    } catch (err) {
      console.warn('Logout error:', err)
    } finally {
      user.value = null
      localStorage.removeItem('token')
      localStorage.removeItem('user')
    }
  }

  const getCurrentUser = async () => {
    const token = localStorage.getItem('token')
    if (!token) {
      user.value = null
      return null
    }

    try {
      const response = await authService.getCurrentUser()

      if (response.data && response.data.data) {
        const userData = response.data.data
        const plainUser = {
          id: userData.id,
          name: userData.name || '',
          email: userData.email || ''
        }
        user.value = plainUser
        localStorage.setItem('user', JSON.stringify(plainUser))
        return user.value
      }
    } catch (err) {
      console.error('Error obteniendo usuario:', err)
      // Si es error 401, limpiar
      if (err.response?.status === 401) {
        logout()
      }
    }

    return null
  }

  // Inicializar desde localStorage
  const initFromStorage = () => {
    const storedUser = localStorage.getItem('user')
    if (storedUser) {
      try {
        user.value = JSON.parse(storedUser)
      } catch {
        user.value = null
      }
    }
  }

  return {
    user,
    loading,
    error,
    login,
    logout,
    getCurrentUser,
    initFromStorage
  }
}
