/**
 * @typedef {Object} AEO
 * @property {number} id
 * @property {string} nombre
 * @property {string} ruc
 * @property {string} direccion
 * @property {string} telefono
 * @property {string} email
 * @property {string} representante
 * @property {string} estado - active|inactive|suspended
 * @property {string} created_at
 * @property {string} updated_at
 */

/**
 * @typedef {Object} CreateAEOData
 * @property {string} nombre
 * @property {string} ruc
 * @property {string} direccion
 * @property {string} telefono
 * @property {string} email
 * @property {string} representante
 * @property {Array<number>} convocatorias_ids
 */

/**
 * @typedef {Object} UpdateAEOData
 * @property {string} nombre
 * @property {string} ruc
 * @property {string} direccion
 * @property {string} telefono
 * @property {string} email
 * @property {string} representante
 */

export const AEO_ESTADOS = {
  ACTIVE: 'active',
  INACTIVE: 'inactive',
  SUSPENDED: 'suspended'
}

export const AEO_ESTADOS_LABELS = {
  active: 'Activa',
  inactive: 'Inactiva',
  suspended: 'Suspendida'
}

export const AEO_FILTROS = {
  ESTADO: 'estado',
  BUSQUEDA: 'busqueda'
}
