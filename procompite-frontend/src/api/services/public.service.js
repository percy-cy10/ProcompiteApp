import { api } from '../clients/axios.client'

export const publicService = {
  // Convocatorias públicas
  getConvocatoriasPublicas: (params = {}) =>
    api.get('/convocatorias/public', { params }),

  // Comunicados públicos
  getComunicados: (params = {}) =>
    api.get('/comunicados/publicos', { params }),

  getComunicadosRecientes: () =>
    api.get('/comunicados/publicos/recientes'),

  // Agentes Económicos públicos
  getAgentesEconomicos: (params = {}) =>
    api.get('/aeos/publicos', { params }),

  // Estadísticas públicas
  getEstadisticas: () =>
    api.get('/public/estadisticas'),

  // Resultados públicos
  getResultados: (params = {}) =>
    api.get('/resultados/public', { params })
}
