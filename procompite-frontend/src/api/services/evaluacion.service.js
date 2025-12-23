import { api } from '../clients/axios.client'
import { API_ENDPOINTS } from 'src/utils/constants/api.constants'

export const evaluacionService = {
  getAll: () => api.get(`${API_ENDPOINTS.EVALUACIONES}`),
  getById: (id) => api.get(`${API_ENDPOINTS.EVALUACIONES}/${id}`),
  create: (data) => api.post(`${API_ENDPOINTS.EVALUACIONES}`, data),
  update: (id, data) => api.put(`${API_ENDPOINTS.EVALUACIONES}/${id}`, data),
  delete: (id) => api.delete(`${API_ENDPOINTS.EVALUACIONES}/${id}`)
}
