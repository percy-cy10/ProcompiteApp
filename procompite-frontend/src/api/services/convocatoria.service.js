import { api } from '../clients/axios.client'
import { API_ENDPOINTS } from 'src/utils/constants/api.constants'

export const convocatoriaService = {
  getAll: () => api.get(`${API_ENDPOINTS.CONVOCATORIAS}`),
  getById: (id) => api.get(`${API_ENDPOINTS.CONVOCATORIAS}/${id}`),
  create: (data) => api.post(`${API_ENDPOINTS.CONVOCATORIAS}`, data),
  update: (id, data) => api.put(`${API_ENDPOINTS.CONVOCATORIAS}/${id}`, data),
  delete: (id) => api.delete(`${API_ENDPOINTS.CONVOCATORIAS}/${id}`),
  publish: (id) => api.post(`${API_ENDPOINTS.CONVOCATORIAS}/${id}/publish`)
}
