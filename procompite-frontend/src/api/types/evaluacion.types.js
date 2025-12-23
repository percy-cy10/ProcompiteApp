/**
 * @typedef {Object} Evaluacion
 * @property {number} id
 * @property {number} aeo_id
 * @property {number} convocatoria_id
 * @property {number} evaluador_id
 * @property {number} puntuacion
 * @property {string} estado - pending|completed|rejected
 * @property {string} comentarios
 * @property {string} created_at
 * @property {string} updated_at
 */

/**
 * @typedef {Object} CreateEvaluacionData
 * @property {number} aeo_id
 * @property {number} convocatoria_id
 * @property {Array<Object>} criterios_puntuacion
 * @property {string} comentarios
 */

/**
 * @typedef {Object} UpdateEvaluacionData
 * @property {number} puntuacion
 * @property {string} estado
 * @property {string} comentarios
 */

export const EVALUACION_ESTADOS = {
  PENDING: 'pending',
  COMPLETED: 'completed',
  REJECTED: 'rejected'
}

export const EVALUACION_ESTADOS_LABELS = {
  pending: 'Pendiente',
  completed: 'Completada',
  rejected: 'Rechazada'
}

export const PUNTUACION_MAXIMA = 100
export const PUNTUACION_MINIMA = 0
