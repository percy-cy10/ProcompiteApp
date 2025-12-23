import { api } from '../clients/axios.client'

export const aeoService = {
  // ✅ CORREGIDO: Endpoints públicos
  getPublicos: (params = {}) =>
    api.get('/aeos/publicos', { params }),

  getPublicoById: (id) =>
    api.get(`/aeos/publicos/${id}`),

  // ✅ CRUD protegido (requiere autenticación)
  getAll: (params = {}) =>
    api.get('/aeos', { params }),

  getById: (id) =>
    api.get(`/aeos/${id}`),

  create: (data) =>
    api.post('/aeos', data),

  update: (id, data) =>
    api.put(`/aeos/${id}`, data),

  delete: (id) =>
    api.delete(`/aeos/${id}`),

  // ✅ Métodos específicos
  cambiarEstado: (id, estado) =>
    api.post(`/aeos/${id}/estado`, { estado }),

  destacar: (id) =>
    api.post(`/aeos/${id}/destacar`),

  quitarDestacado: (id) =>
    api.post(`/aeos/${id}/quitar-destacado`)
}
