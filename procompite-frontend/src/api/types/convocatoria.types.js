/**
 * @typedef {Object} Convocatoria
 * @property {number} id
 * @property {string} titulo
 * @property {string} descripcion
 * @property {string} estado - draft|published|closed
 * @property {string} fecha_inicio
 * @property {string} fecha_fin
 * @property {number} presupuesto
 * @property {number} numero_aeos
 * @property {string} created_at
 * @property {string} updated_at
 */

/**
 * @typedef {Object} CreateConvocatoriaData
 * @property {string} titulo
 * @property {string} descripcion
 * @property {string} fecha_inicio
 * @property {string} fecha_fin
 * @property {number} presupuesto
 * @property {Array<Object>} criterios
 */

/**
 * @typedef {Object} UpdateConvocatoriaData
 * @property {string} titulo
 * @property {string} descripcion
 * @property {string} fecha_inicio
 * @property {string} fecha_fin
 * @property {number} presupuesto
 * @property {Array<Object>} criterios
 */

export const CONVOCATORIA_ESTADOS = {
  DRAFT: 'draft',
  PUBLISHED: 'published',
  CLOSED: 'closed'
}

export const CONVOCATORIA_ESTADOS_LABELS = {
  draft: 'Borrador',
  published: 'Publicada',
  closed: 'Cerrada'
}

export const CONVOCATORIA_FILTROS = {
  ESTADO: 'estado',
  FECHA_INICIO: 'fecha_inicio',
  FECHA_FIN: 'fecha_fin',
  PRESUPUESTO_MIN: 'presupuesto_min',
  PRESUPUESTO_MAX: 'presupuesto_max'
}
