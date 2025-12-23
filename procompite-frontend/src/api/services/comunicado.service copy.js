import { api } from '../clients/axios.client'

export const comunicadoService = {
  // ✅ CORREGIDO: Endpoints públicos
  getPublicos: (params = {}) =>
    api.get('/comunicados/publicos', { params }),

  getPublicoById: (id) =>
    api.get(`/comunicados/publicos/${id}`),

  getRecientes: () =>
    api.get('/comunicados/publicos/recientes'),

  // ✅ CRUD protegido
  getAll: (params = {}) =>
    api.get('/comunicados', { params }),

  getById: (id) =>
    api.get(`/comunicados/${id}`),

  create: (data) =>
    api.post('/comunicados', data),

  update: (id, data) =>
    api.put(`/comunicados/${id}`, data),

  delete: (id) =>
    api.delete(`/comunicados/${id}`),

  // ✅ Métodos específicos
  cambiarEstado: (id, estado) =>
    api.post(`/comunicados/${id}/estado`, { estado }),

  destacar: (id) =>
    api.post(`/comunicados/${id}/destacar`),

  quitarDestacado: (id) =>
    api.post(`/comunicados/${id}/quitar-destacado`)
}
