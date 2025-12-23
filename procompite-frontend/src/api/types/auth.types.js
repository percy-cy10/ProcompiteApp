/**
 * @typedef {Object} User
 * @property {number} id
 * @property {string} nombre
 * @property {string} email
 * @property {string} role
 * @property {Array<string>} permissions
 * @property {boolean} activo
 * @property {string} created_at
 * @property {string} updated_at
 */

/**
 * @typedef {Object} LoginCredentials
 * @property {string} email
 * @property {string} password
 */

/**
 * @typedef {Object} RegisterData
 * @property {string} nombre
 * @property {string} email
 * @property {string} password
 * @property {string} password_confirmation
 */

/**
 * @typedef {Object} AuthResponse
 * @property {string} token
 * @property {User} user
 */

/**
 * @typedef {Object} ProfileUpdate
 * @property {string} nombre
 * @property {string} email
 * @property {string} telefono
 * @property {string} foto
 */

export const AUTH_ROLES = {
  ADMIN: 'admin',
  GERENTE: 'gerente',
  EVALUADOR: 'evaluador',
  AEO: 'aeo'
}

export const AUTH_PERMISSIONS = {
  VIEW_CONVOCATORIAS: 'view_convocatorias',
  CREATE_CONVOCATORIA: 'create_convocatoria',
  EDIT_CONVOCATORIA: 'edit_convocatoria',
  DELETE_CONVOCATORIA: 'delete_convocatoria',
  PUBLISH_CONVOCATORIA: 'publish_convocatoria',
  VIEW_AEOS: 'view_aeos',
  CREATE_AEO: 'create_aeo',
  EDIT_AEO: 'edit_aeo',
  DELETE_AEO: 'delete_aeo',
  VIEW_EVALUACIONES: 'view_evaluaciones',
  CREATE_EVALUACION: 'create_evaluacion',
  EDIT_EVALUACION: 'edit_evaluacion',
  DELETE_EVALUACION: 'delete_evaluacion'
}
