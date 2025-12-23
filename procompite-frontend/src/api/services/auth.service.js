import { api } from '../clients/axios.client'
import { API_ENDPOINTS } from 'src/utils/constants/api.constants'

// Función para convertir objetos reactivos a objetos planos
const toPlainObject = (obj) => {
  if (!obj || typeof obj !== 'object') return obj

  // Si es un objeto Vue reactivo o tiene estructura circular
  if (obj && obj.__v_isRef) {
    return toPlainObject(obj.value)
  }

  // Si es un array
  if (Array.isArray(obj)) {
    return obj.map(item => toPlainObject(item))
  }

  // Si es un objeto simple
  const plainObj = {}
  for (const key in obj) {
    if (key.startsWith('__v_') || key === 'deps' || key === 'sub' || key === 'effects') {
      continue // Saltar propiedades internas de Vue
    }
    if (typeof obj[key] === 'object' && obj[key] !== null) {
      plainObj[key] = toPlainObject(obj[key])
    } else {
      plainObj[key] = obj[key]
    }
  }
  return plainObj
}

export const authService = {
  login: (credentials) => {
    const plainCredentials = toPlainObject(credentials)
    console.log('Enviando credenciales:', plainCredentials)
    return api.post(`${API_ENDPOINTS}/login`, plainCredentials)
  },

  register: (userData) => {
    const plainUserData = toPlainObject(userData)
    return api.post(`${API_ENDPOINTS}/register`, plainUserData)
  },

  logout: () => {
    return api.post(`${API_ENDPOINTS}/logout`)
  },

  refreshToken: () => {
    return api.post(`${API_ENDPOINTS}/refresh`)
  },

  getCurrentUser: () => {
    return api.get(`${API_ENDPOINTS}/me`)
  },

  updateProfile: (userData) => {
    const plainUserData = toPlainObject(userData)
    return api.put(`${API_ENDPOINTS}/profile`, plainUserData)
  },

  forgotPassword: (email) => {
    return api.post(`${API_ENDPOINTS}/forgot-password`, { email })
  },

  resetPassword: (data) => {
    const plainData = toPlainObject(data)
    return api.post(`${API_ENDPOINTS}/reset-password`, plainData)
  }
}
