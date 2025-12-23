import axios from 'axios'
import { auth } from 'src/utils/auth'

// Crear una sola instancia de axios
export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
  timeout: 60000,
  headers: {
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
  }
})

// Lista de rutas públicas que no requieren autenticación
const publicRoutes = [
  '/auth/login',
  '/auth/register',
  '/auth/forgot-password',
  '/auth/reset-password',
  '/auth/refresh',
  '/comunicados/publicos',
  '/comunicados/publicos/recientes'
]

// Función para verificar si una URL es pública
const isPublicRoute = (url) => {
  return publicRoutes.some(route => url.includes(route))
}

// Interceptor para agregar token automáticamente
api.interceptors.request.use(
  async (config) => {
    // Si es una ruta pública, no verificar autenticación
    if (isPublicRoute(config.url)) {
      return config
    }

    // Verificar autenticación solo para rutas protegidas
    const isAuthenticated = await auth.isAuthenticated()
    if (!isAuthenticated) {
      auth.clear()
      throw new axios.Cancel('Sesión expirada')
    }

    const token = auth.getToken()

    // Si es FormData, NO establezcas Content-Type (el navegador lo hará)
    if (config.data instanceof FormData) {
      delete config.headers['Content-Type']
    } else if (config.data && typeof config.data === 'object') {
      config.headers['Content-Type'] = 'application/json'
    }

    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }

    return config
  },
  (error) => {
    console.error('Error en request interceptor:', error)
    return Promise.reject(error)
  }
)

// Interceptor para respuestas
api.interceptors.response.use(
  (response) => {
    return response
  },
  async (error) => {
    // Si la petición fue cancelada, no hacer nada
    if (axios.isCancel(error)) {
      console.log('Petición cancelada:', error.message)
      return Promise.reject(error)
    }

    const originalRequest = error.config

    // Solo manejar error 401 si no es un intento de refresh
    if (error.response?.status === 401 && !originalRequest._retry) {
      originalRequest._retry = true

      try {
        // Intentar refresh token
        const success = await auth.refreshToken()
        if (success) {
          // Reintentar la petición original con nuevo token
          const token = auth.getToken()
          originalRequest.headers.Authorization = `Bearer ${token}`
          return api(originalRequest)
        }
      } catch (refreshError) {
        console.error('Error al renovar token:', refreshError)
      }

      // Si no se pudo renovar, limpiar y redirigir
      auth.clear()
    }

    // Manejar otros errores comunes
    if (error.response?.status === 422) {
      console.error('Error de validación:', error.response.data)
    } else if (error.response?.status >= 500) {
      console.error('Error del servidor:', error.response.data)
    }

    return Promise.reject(error)
  }
)

export default api
