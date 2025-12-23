import axios from 'axios'

// Crear una sola instancia de axios
export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
  timeout: 30000,
  headers: {
    'Accept': 'application/json',
    'X-Requested-With': 'XMLHttpRequest'
  }
})

// Lista de rutas públicas que NO requieren token
const publicRoutes = [
  '/login',
  '/auth/login',
  '/register',
  '/auth/register',
  '/forgot-password',
  '/auth/forgot-password',
  '/reset-password',
  '/auth/reset-password',
  '/refresh',
  '/auth/refresh'
]

// Interceptor para agregar token automáticamente
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')

    // Verificar si es una ruta pública
    const isPublicRoute = publicRoutes.some(route =>
      config.url?.includes(route)
    )

    // Solo agregar token si existe y NO es ruta pública
    if (token && !isPublicRoute) {
      config.headers.Authorization = `Bearer ${token}`
    }

    // Si es FormData, NO establezcas Content-Type
    if (config.data instanceof FormData) {
      delete config.headers['Content-Type']
    } else if (config.data && typeof config.data === 'object') {
      config.headers['Content-Type'] = 'application/json'
    }

    // DEBUG: Mostrar petición
    console.log(`📤 ${config.method?.toUpperCase()} ${config.url}`, {
      isPublic: isPublicRoute,
      hasToken: !!token,
      data: config.data
    })

    return config
  },
  (error) => {
    console.error('Error en request interceptor:', error)
    return Promise.reject(error)
  }
)

// Interceptor para respuestas - SIMPLIFICADO
api.interceptors.response.use(
  (response) => {
    console.log(`✅ ${response.status} ${response.config.url}`)
    return response
  },
  (error) => {
    const originalRequest = error.config
    console.error(`❌ ${error.response?.status || 'No response'} ${originalRequest?.url}`, error.message)

    // Solo manejar error 401 si NO es una ruta pública
    if (error.response?.status === 401) {
      const isPublicRoute = publicRoutes.some(route =>
        originalRequest?.url?.includes(route)
      )

      if (!isPublicRoute) {
        console.warn('Token inválido o expirado')

        // Limpiar tokens
        localStorage.removeItem('auth_token')
        localStorage.removeItem('auth_user')
        localStorage.removeItem('refresh_token')

        // Redirigir a login si no estamos ya en login
        if (!window.location.pathname.includes('/login')) {
          window.location.href = '/login'
        }
      } else {
        // Si es ruta pública (login) y da 401, es credenciales incorrectas
        console.log('Credenciales incorrectas en login')
      }
    }

    return Promise.reject(error)
  }
)

export default api
