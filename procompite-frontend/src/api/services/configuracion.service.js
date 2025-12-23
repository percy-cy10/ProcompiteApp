import { api } from '../clients/axios.client'
import { API_ENDPOINTS } from 'src/utils/constants/api.constants'

export const configuracionService = {
  getUsers: () => api.get(`${API_ENDPOINTS.USERS}`),
  getUser: (id) => api.get(`${API_ENDPOINTS.USERS}/${id}`),
  createUser: (data) => api.post(`${API_ENDPOINTS.USERS}`, data),
  updateUser: (id, data) => api.put(`${API_ENDPOINTS.USERS}/${id}`, data),
  deleteUser: (id) => api.delete(`${API_ENDPOINTS.USERS}/${id}`),
  getRoles: () => api.get(`${API_ENDPOINTS.ROLES}`),
  getRole: (id) => api.get(`${API_ENDPOINTS.ROLES}/${id}`),
  createRole: (data) => api.post(`${API_ENDPOINTS.ROLES}`, data),
  updateRole: (id, data) => api.put(`${API_ENDPOINTS.ROLES}/${id}`, data),
  deleteRole: (id) => api.delete(`${API_ENDPOINTS.ROLES}/${id}`)
}
