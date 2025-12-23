import { api } from '../clients/axios.client'

export const comunicadoService = {
  getAll: (params = {}) =>
    api.get('/comunicados', { params }),

  getById: (id) =>
    api.get(`/comunicados/${id}`),

  create: (data) => {
    return api.post('/comunicados', data)
  },

  update: (id, data) => {
    // Para FormData, usar PUT directamente
    if (data instanceof FormData) {
      return api.put(`/comunicados/${id}`, data)
    }
    return api.put(`/comunicados/${id}`, data)
  },

  delete: (id) =>
    api.delete(`/comunicados/${id}`),

  cambiarEstado: (id, estado) =>
    api.patch(`/comunicados/${id}/estado`, { estado }),

  destacar: (id) =>
    api.post(`/comunicados/${id}/destacar`),

  quitarDestacado: (id) =>
    api.post(`/comunicados/${id}/quitar-destacado`),

  getPublicos: (params = {}) =>
    api.get('/comunicados/publicos', { params }),

  getPublicoById: (id) =>
    api.get(`/comunicados/publicos/${id}`),

  getRecientes: () =>
    api.get('/comunicados/publicos/recientes')
}
