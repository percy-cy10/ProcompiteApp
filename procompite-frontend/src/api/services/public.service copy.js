import { api } from '../clients/axios.client'

/**
 * Servicio de datos públicos
 * Para acceso a datos sin autenticación
 * Endpoint base: /api/v1/publico/
 */

export const publicService = {
  // ==================== COMUNICADOS ====================
  
  /**
   * Obtener lista de comunicados públicos
   * @param {Object} params - Parámetros de búsqueda y filtros
   * @param {number} params.page - Número de página (default: 1)
   * @param {number} params.per_page - Elementos por página (default: 10)
   * @param {string} params.search - Términos de búsqueda
   * @param {string} params.categoria - Filtro por categoría
   * @param {number} params.ubigeo_id - Filtro por ubicación
   * @param {boolean} params.destacados - Solo destacados
   * @returns {Promise} Lista paginada de comunicados
   */
  getComunicados: (params = {}) =>
    api.get('/publico/comunicados', { params }),

  /**
   * Obtener detalles de un comunicado específico
   * @param {number} id - ID del comunicado
   * @returns {Promise} Datos del comunicado
   */
  getComunicadoById: (id) =>
    api.get(`/publico/comunicados/${id}`),

  /**
   * Obtener comunicados públicos por ubicación
   * @param {number} ubigeoId - ID del ubigeo
   * @param {Object} params - Parámetros adicionales
   * @returns {Promise} Comunicados de esa ubicación
   */
  getComunicadosPorUbigeo: (ubigeoId, params = {}) =>
    api.get(`/publico/comunicados/ubigeo/${ubigeoId}`, { params }),

  // ==================== AEOs ====================

  /**
   * Obtener lista de AEOs públicos
   * @param {Object} params - Parámetros de búsqueda y filtros
   * @param {number} params.page - Número de página
   * @param {number} params.per_page - Elementos por página
   * @param {string} params.search - Términos de búsqueda
   * @param {number} params.ubigeo_id - Filtro por ubicación
   * @returns {Promise} Lista paginada de AEOs
   */
  getAEOs: (params = {}) =>
    api.get('/publico/aeos', { params }),

  /**
   * Obtener detalles de un AEO específico
   * @param {number} id - ID del AEO
   * @returns {Promise} Datos del AEO
   */
  getAEOById: (id) =>
    api.get(`/publico/aeos/${id}`),

  /**
   * Obtener AEOs públicos por ubicación
   * @param {number} ubigeoId - ID del ubigeo
   * @param {Object} params - Parámetros adicionales
   * @returns {Promise} AEOs de esa ubicación
   */
  getAEOsPorUbigeo: (ubigeoId, params = {}) =>
    api.get(`/publico/aeos/ubigeo/${ubigeoId}`, { params }),

  /**
   * Buscar AEOs por nombre, código, email, etc
   * @param {string} query - Término de búsqueda
   * @param {Object} params - Parámetros adicionales
   * @returns {Promise} AEOs que coinciden
   */
  buscarAEOs: (query, params = {}) =>
    api.get('/publico/aeos', { params: { search: query, ...params } }),

  // ==================== UBICACIONES (UBIGEO) ====================

  /**
   * Obtener lista completa de ubigeos
   * @returns {Promise} Todos los ubigeos
   */
  getUbigeos: () =>
    api.get('/publico/ubigeos'),

  /**
   * Obtener detalles de un ubigeo específico
   * @param {number} id - ID del ubigeo
   * @returns {Promise} Datos del ubigeo
   */
  getUbigeoById: (id) =>
    api.get(`/publico/ubigeos/${id}`),

  /**
   * Obtener lista de departamentos
   * @returns {Promise} Array de departamentos
   */
  getDepartamentos: () =>
    api.get('/publico/ubigeos/departamentos'),

  /**
   * Obtener provincias de un departamento
   * @param {number} departamentoId - ID del departamento
   * @returns {Promise} Array de provincias
   */
  getProvincias: (departamentoId) =>
    api.get(`/publico/ubigeos/${departamentoId}/provincias`),

  /**
   * Obtener distritos de una provincia
   * @param {number} provinciaId - ID de la provincia
   * @returns {Promise} Array de distritos
   */
  getDistritos: (provinciaId) =>
    api.get(`/publico/ubigeos/${provinciaId}/distritos`),

  // ==================== CONVOCATORIAS ====================

  /**
   * Obtener lista de convocatorias públicas
   * @param {Object} params - Parámetros de búsqueda y filtros
   * @returns {Promise} Lista paginada de convocatorias
   */
  getConvocatorias: (params = {}) =>
    api.get('/publico/convocatorias', { params }),

  /**
   * Obtener detalles de una convocatoria específica
   * @param {number} id - ID de la convocatoria
   * @returns {Promise} Datos de la convocatoria
   */
  getConvocatoriaById: (id) =>
    api.get(`/publico/convocatorias/${id}`),

  // ==================== RESULTADOS ====================

  /**
   * Obtener lista de resultados públicos
   * @param {Object} params - Parámetros de búsqueda y filtros
   * @returns {Promise} Lista paginada de resultados
   */
  getResultados: (params = {}) =>
    api.get('/publico/resultados', { params }),

  /**
   * Obtener detalles de un resultado específico
   * @param {number} id - ID del resultado
   * @returns {Promise} Datos del resultado
   */
  getResultadoById: (id) =>
    api.get(`/publico/resultados/${id}`)
}

export default publicService
