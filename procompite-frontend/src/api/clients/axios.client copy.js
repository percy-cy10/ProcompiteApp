import axios from 'axios'
// import { useAuthStore } from 'src/stores/auth.store'

// Crear una sola instancia de axios
export const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1',
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

// Interceptor para agregar token automáticamente
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token')

    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }

    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Interceptor para respuestas
api.interceptors.response.use(
  (response) => {
    return response
  },
  (error) => {

  //   // ✅ SOLO si es 401 (token inválido/expirado)
  //   if (error.response?.status === 401) {
  //     console.warn('❌ Token inválido o expirado. Redirigiendo a login...')

  //     // Limpiar autenticación
  //     const authStore = useAuthStore()
  //     authStore.clearAuth()

  //     // Redirigir a login
  //     if (typeof window !== 'undefined') {
  //       window.location.href = '/login'
  //     }

  //     return Promise.reject(error)
  //   }

  //   // ✅ Para OTROS errores (400, 404, 500, etc.), NO limpies la autenticación
  //   // Solo registra el error y rechaza la promesa
  //   console.error('⚠️ Error en la solicitud:', {
  //     status: error.response?.status,
  //     message: error.response?.data?.message || error.message,
  //     url: error.config?.url,
  //     data: error.response?.data
  //   })

    // ✅ NO hagas nada aquí - deja que el componente maneje el error
    return Promise.reject(error)
  }
)

//export default api
